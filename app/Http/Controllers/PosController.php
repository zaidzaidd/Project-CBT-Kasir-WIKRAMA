<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    /**
     * Display the cashier POS dashboard.
     */
    public function index(Request $request): View
    {
        $products = Product::query()
            ->orderByRaw('CASE WHEN stok > 0 THEN 0 ELSE 1 END')
            ->orderBy('nama_produk')
            ->get();

        $categories = ['Semua', 'Makanan', 'Minuman', 'Paket Hemat'];

        return view('pos.index', [
            'products' => $products,
            'categories' => $categories,
            'cart' => $this->buildCartPayload(),
            'settings' => Setting::allMapped(),
            'activeCategory' => $request->string('kategori', 'Semua')->toString(),
            'searchQuery' => $request->string('search', '')->toString(),
        ]);
    }

    /**
     * Add a product to the session cart.
     */
    public function addToCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        $addQty = (int) ($validated['qty'] ?? 1);

        if ($product->stok <= 0) {
            return $this->cartErrorResponse($request, "Stok {$product->nama_produk} sedang habis.");
        }

        $cart = session('pos_cart', []);
        $currentQty = (int) ($cart[$product->id]['qty'] ?? 0);
        $nextQty = $currentQty + $addQty;

        if ($nextQty > $product->stok) {
            return $this->cartErrorResponse($request, "Maksimal stok tersedia untuk {$product->nama_produk} adalah {$product->stok}.");
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'qty' => $nextQty,
        ];

        session(['pos_cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$product->nama_produk} ditambahkan ke daftar belanja.",
                'cart' => $this->buildCartPayload(),
            ]);
        }

        return back();
    }

    /**
     * Update quantity or remove an item in the session cart.
     */
    public function updateCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'action' => ['nullable', 'in:increment,decrement,remove,set'],
            'qty' => ['nullable', 'integer', 'min:0'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        $cart = session('pos_cart', []);
        $currentQty = (int) ($cart[$product->id]['qty'] ?? 0);
        $action = $validated['action'] ?? 'set';

        $newQty = match ($action) {
            'increment' => $currentQty + 1,
            'decrement' => $currentQty - 1,
            'remove' => 0,
            default => (int) ($validated['qty'] ?? $currentQty),
        };

        if ($newQty <= 0) {
            unset($cart[$product->id]);
        } else {
            if ($newQty > $product->stok) {
                return $this->cartErrorResponse($request, "Stok {$product->nama_produk} tersisa {$product->stok}.");
            }
            $cart[$product->id] = [
                'product_id' => $product->id,
                'qty' => $newQty,
            ];
        }

        session(['pos_cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $this->buildCartPayload(),
            ]);
        }

        return back();
    }

    /**
     * Clear all items from the session cart.
     */
    public function clearCart(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget('pos_cart');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $this->buildCartPayload(),
            ]);
        }

        return back();
    }

    /**
     * Show the payment screen for the current cart.
     */
    public function checkout(): View|RedirectResponse
    {
        $cart = $this->buildCartPayload();

        if (count($cart['items']) === 0) {
            return redirect()->route('kasir.index')->with('error', 'Daftar belanja masih kosong. Pilih produk terlebih dahulu.');
        }

        return view('pos.checkout', [
            'cart' => $cart,
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Process payment, persist transaction, and decrement stock atomically.
     */
    public function processPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:Cash,QRIS,Transfer'],
            'kategori_pelanggan' => ['required', 'in:Siswa,Guru / Staf,Tamu,Siswa / Guru / Tamu'],
            'uang_diterima' => ['required', 'numeric', 'min:0'],
        ], [
            'uang_diterima.required' => 'Masukkan nominal uang yang diterima.',
            'uang_diterima.numeric' => 'Nominal uang diterima harus berupa angka.',
        ]);

        $sessionCart = session('pos_cart', []);

        if (empty($sessionCart)) {
            return redirect()->route('kasir.index')->with('error', 'Daftar belanja masih kosong.');
        }

        $settings = Setting::allMapped();
        $taxPercent = max(0, (float) ($settings['pajak_persen'] ?? 0));

        $transaction = DB::transaction(function () use ($sessionCart, $validated, $taxPercent): Transaction {
            $subtotal = 0;
            $lockedLines = [];

            foreach ($sessionCart as $productId => $entry) {
                $qty = max(1, (int) ($entry['qty'] ?? 0));
                $product = Product::query()->whereKey($productId)->lockForUpdate()->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang tidak ditemukan.',
                    ]);
                }

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok produk {$product->nama_produk} tidak mencukupi (tersisa {$product->stok}).",
                    ]);
                }

                $lineSubtotal = (float) $product->harga * $qty;
                $subtotal += $lineSubtotal;
                $lockedLines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $pajak = round($subtotal * ($taxPercent / 100));
            $total = $subtotal + $pajak;

            $uangDiterima = $validated['metode_pembayaran'] === 'Cash'
                ? (float) $validated['uang_diterima']
                : $total;

            if ($validated['metode_pembayaran'] === 'Cash' && $uangDiterima < $total) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang diterima kurang dari total belanja (Rp ' . number_format($total, 0, ',', '.') . ').',
                ]);
            }

            $kembalian = max(0, $uangDiterima - $total);
            $authUser = Auth::user();
            $user = $authUser instanceof User ? $authUser : null;

            $todayCount = Transaction::query()
                ->whereDate('created_at', now()->toDateString())
                ->lockForUpdate()
                ->count();

            $kodeTransaksi = sprintf('TRX-%s-%03d', now()->format('Ymd'), $todayCount + 1);

            while (Transaction::query()->where('kode_transaksi', $kodeTransaksi)->exists()) {
                $todayCount++;
                $kodeTransaksi = sprintf('TRX-%s-%03d', now()->format('Ymd'), $todayCount + 1);
            }

            $transaction = Transaction::query()->create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => $user?->id,
                'kasir_name' => $user?->name ?? 'Kasir 01',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'kategori_pelanggan' => $validated['kategori_pelanggan'],
                'subtotal' => $subtotal,
                'pajak' => $pajak,
                'total' => $total,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
            ]);

            foreach ($lockedLines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $product->decrement('stok', $line['qty']);

                TransactionItem::query()->create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $product->kategori,
                    'harga' => $product->harga,
                    'qty' => $line['qty'],
                    'subtotal' => $line['subtotal'],
                ]);
            }

            return $transaction;
        });

        session()->forget('pos_cart');

        return redirect()->route('kasir.success', $transaction);
    }

    /**
     * Show the transaction success summary page.
     */
    public function success(Transaction $transaction): View
    {
        $transaction->load('items');

        return view('pos.success', [
            'transaction' => $transaction,
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Show a printable receipt page for a transaction.
     */
    public function receipt(Transaction $transaction): View
    {
        $transaction->load('items');

        return view('pos.receipt', [
            'transaction' => $transaction,
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Build a structured cart summary synchronized against database product records.
     *
     * @return array{
     *   items: list<array{
     *     product_id: int,
     *     nama_produk: string,
     *     kategori: string,
     *     harga: float,
     *     qty: int,
     *     stok: int,
     *     subtotal: float,
     *     image_url: ?string
     *   }>,
     *   item_count: int,
     *   subtotal: float,
     *   pajak_persen: float,
     *   pajak: float,
     *   total: float
     * }
     */
    private function buildCartPayload(): array
    {
        $sessionCart = session('pos_cart', []);

        if (empty($sessionCart)) {
            $taxPercent = max(0, (float) (Setting::getValue('pajak_persen', '0') ?? 0));

            return [
                'items' => [],
                'item_count' => 0,
                'subtotal' => 0.0,
                'pajak_persen' => $taxPercent,
                'pajak' => 0.0,
                'total' => 0.0,
            ];
        }

        $products = Product::query()
            ->whereIn('id', array_keys($sessionCart))
            ->get()
            ->keyBy('id');

        $items = [];
        $cleanedCart = [];
        $subtotal = 0.0;
        $itemCount = 0;

        foreach ($sessionCart as $productId => $entry) {
            $product = $products->get((int) $productId);
            if (! $product || $product->stok <= 0) {
                continue;
            }

            $qty = min((int) ($entry['qty'] ?? 1), $product->stok);
            if ($qty <= 0) {
                continue;
            }

            $harga = (float) $product->harga;
            $lineSubtotal = $harga * $qty;
            $subtotal += $lineSubtotal;
            $itemCount += $qty;

            $cleanedCart[$product->id] = [
                'product_id' => $product->id,
                'qty' => $qty,
            ];

            $items[] = [
                'product_id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'kategori' => $product->kategori,
                'harga' => $harga,
                'qty' => $qty,
                'stok' => $product->stok,
                'subtotal' => $lineSubtotal,
                'image_url' => $product->imageUrl(),
            ];
        }

        if ($cleanedCart !== $sessionCart) {
            session(['pos_cart' => $cleanedCart]);
        }

        $taxPercent = max(0, (float) (Setting::getValue('pajak_persen', '0') ?? 0));
        $pajak = round($subtotal * ($taxPercent / 100));

        return [
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'pajak_persen' => $taxPercent,
            'pajak' => $pajak,
            'total' => $subtotal + $pajak,
        ];
    }

    /**
     * Return a consistent cart error response for JSON or HTML callers.
     */
    private function cartErrorResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'cart' => $this->buildCartPayload(),
            ], 422);
        }

        return back()->with('error', $message);
    }
}
