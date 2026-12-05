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
        $quantityToAdd = (int) ($validated['qty'] ?? 1);

        if ($product->stok <= 0) {
            return $this->cartErrorResponse($request, "Stok {$product->nama_produk} sedang habis.");
        }

        $cartContents = session('pos_cart', []);
        $currentQuantity = (int) ($cartContents[$product->id]['qty'] ?? 0);
        $updatedQuantity = $currentQuantity + $quantityToAdd;

        if ($updatedQuantity > $product->stok) {
            return $this->cartErrorResponse($request, "Maksimal stok tersedia untuk {$product->nama_produk} adalah {$product->stok}.");
        }

        $cartContents[$product->id] = [
            'product_id' => $product->id,
            'qty' => $updatedQuantity,
        ];

        session(['pos_cart' => $cartContents]);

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
        $cartContents = session('pos_cart', []);
        $currentQuantity = (int) ($cartContents[$product->id]['qty'] ?? 0);
        $cartAction = $validated['action'] ?? 'set';

        $updatedQuantity = match ($cartAction) {
            'increment' => $currentQuantity + 1,
            'decrement' => $currentQuantity - 1,
            'remove' => 0,
            default => (int) ($validated['qty'] ?? $currentQuantity),
        };

        if ($updatedQuantity <= 0) {
            unset($cartContents[$product->id]);
        } else {
            if ($updatedQuantity > $product->stok) {
                return $this->cartErrorResponse($request, "Stok {$product->nama_produk} tersisa {$product->stok}.");
            }
            $cartContents[$product->id] = [
                'product_id' => $product->id,
                'qty' => $updatedQuantity,
            ];
        }

        session(['pos_cart' => $cartContents]);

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
            $cartLines = [];

            // 1. Kunci produk dan pastikan stok masih cukup.
            foreach ($sessionCart as $productId => $cartItem) {
                $quantity = max(1, (int) ($cartItem['qty'] ?? 0));
                $product = Product::query()->whereKey($productId)->lockForUpdate()->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang tidak ditemukan.',
                    ]);
                }

                if ($product->stok < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok produk {$product->nama_produk} tidak mencukupi (tersisa {$product->stok}).",
                    ]);
                }

                $lineSubtotal = (float) $product->harga * $quantity;
                $subtotal += $lineSubtotal;
                $cartLines[] = [
                    'product' => $product,
                    'qty' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            // 2. Hitung pajak, total belanja, dan kembalian.
            $tax = round($subtotal * ($taxPercent / 100));
            $total = $subtotal + $tax;
            $amountReceived = $validated['metode_pembayaran'] === 'Cash'
                ? (float) $validated['uang_diterima']
                : $total;

            if ($validated['metode_pembayaran'] === 'Cash' && $amountReceived < $total) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang diterima kurang dari total belanja (Rp ' . number_format($total, 0, ',', '.') . ').',
                ]);
            }

            $change = max(0, $amountReceived - $total);
            $cashier = Auth::user();
            $cashierUser = $cashier instanceof User ? $cashier : null;

            $todayCount = Transaction::query()
                ->whereDate('created_at', now()->toDateString())
                ->lockForUpdate()
                ->count();

            $transactionCode = sprintf('TRX-%s-%03d', now()->format('Ymd'), $todayCount + 1);

            while (Transaction::query()->where('kode_transaksi', $transactionCode)->exists()) {
                $todayCount++;
                $transactionCode = sprintf('TRX-%s-%03d', now()->format('Ymd'), $todayCount + 1);
            }

            // 3. Simpan transaksi dan detail produk dalam satu proses.
            $transaction = Transaction::query()->create([
                'kode_transaksi' => $transactionCode,
                'user_id' => $cashierUser?->id,
                'kasir_name' => $cashierUser?->name ?? 'Kasir 01',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'kategori_pelanggan' => $validated['kategori_pelanggan'],
                'subtotal' => $subtotal,
                'pajak' => $tax,
                'total' => $total,
                'uang_diterima' => $amountReceived,
                'kembalian' => $change,
            ]);

            foreach ($cartLines as $line) {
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

        $cartItems = [];
        $cleanedCart = [];
        $subtotal = 0.0;
        $itemCount = 0;

        foreach ($sessionCart as $productId => $cartItem) {
            $product = $products->get((int) $productId);
            if (! $product || $product->stok <= 0) {
                continue;
            }

            $quantity = min((int) ($cartItem['qty'] ?? 1), $product->stok);
            if ($quantity <= 0) {
                continue;
            }

            $price = (float) $product->harga;
            $lineSubtotal = $price * $quantity;
            $subtotal += $lineSubtotal;
            $itemCount += $quantity;

            $cleanedCart[$product->id] = [
                'product_id' => $product->id,
                'qty' => $quantity,
            ];

            $cartItems[] = [
                'product_id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'kategori' => $product->kategori,
                'harga' => $price,
                'qty' => $quantity,
                'stok' => $product->stok,
                'subtotal' => $lineSubtotal,
                'image_url' => $product->imageUrl(),
            ];
        }

        if ($cleanedCart !== $sessionCart) {
            session(['pos_cart' => $cleanedCart]);
        }

        $taxPercent = max(0, (float) (Setting::getValue('pajak_persen', '0') ?? 0));
        $tax = round($subtotal * ($taxPercent / 100));

        return [
            'items' => $cartItems,
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'pajak_persen' => $taxPercent,
            'pajak' => $tax,
            'total' => $subtotal + $tax,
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
