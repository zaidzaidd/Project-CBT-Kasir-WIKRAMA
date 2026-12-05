<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the stock management page.
     */
    public function index(Request $request): View
    {
        $settings = Setting::allMapped();
        $lowThreshold = max(1, (int) ($settings['ambang_stok_menipis'] ?? 5));

        $statusFilter = $request->string('status', 'semua')->toString();
        $search = trim($request->string('search', '')->toString());

        $allProducts = Product::query()->get();
        $totalProducts = $allProducts->count();
        $totalStockUnits = (int) $allProducts->sum('stok');
        $lowStockCount = $allProducts->filter(fn (Product $product): bool => $product->stok > 0 && $product->stok <= $lowThreshold)->count();
        $outOfStockCount = $allProducts->filter(fn (Product $product): bool => $product->stok <= 0)->count();

        $productQuery = Product::query()->latest();

        if ($search !== '') {
            $productQuery->where(function ($productSearchQuery) use ($search): void {
                $productSearchQuery->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($statusFilter === 'tersedia') {
            $productQuery->where('stok', '>', $lowThreshold);
        } elseif ($statusFilter === 'menipis') {
            $productQuery->where('stok', '>', 0)->where('stok', '<=', $lowThreshold);
        } elseif ($statusFilter === 'habis') {
            $productQuery->where('stok', '<=', 0);
        }

        $products = $productQuery->get();

        return view('products.index', [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'totalStockUnits' => $totalStockUnits,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'lowThreshold' => $lowThreshold,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'settings' => $settings,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('products.create', [
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
            'harga.required' => 'Harga produk wajib diisi.',
            'stok.required' => 'Jumlah stok wajib diisi.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        Product::query()->create([
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $productData = [
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
        ];

        if ($request->hasFile('gambar')) {
            if ($product->gambar && str_starts_with($product->gambar, 'produk/')) {
                Storage::disk('public')->delete($product->gambar);
            }
            $productData['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $product->update($productData);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Add stock quantity directly to an existing product (Admin only).
     */
    public function restock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'tambah_stok' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'tambah_stok.required' => 'Jumlah tambahan stok wajib diisi.',
            'tambah_stok.integer' => 'Jumlah tambahan stok harus berupa angka bulat.',
            'tambah_stok.min' => 'Minimal tambahan stok adalah 1.',
        ]);

        $addedStock = (int) $validated['tambah_stok'];
        $product->increment('stok', $addedStock);
        $newStock = $product->fresh()?->stok ?? ($product->stok + $addedStock);

        return redirect()
            ->route('products.index')
            ->with('success', "Stok {$product->nama_produk} berhasil ditambah +{$addedStock} (Stok sekarang: {$newStock}).");
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->gambar && str_starts_with($product->gambar, 'produk/')) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
