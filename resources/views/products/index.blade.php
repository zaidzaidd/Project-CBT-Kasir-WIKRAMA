@extends('layouts.app')

@section('title', 'Stok Barang')

@section('header-left')
    <h2 class="text-lg font-extrabold text-slate-900">Stok Barang</h2>
@endsection

@section('content')
    @php
        $canManageProducts = auth()->user() instanceof \App\Models\User && auth()->user()->isAdmin();
    @endphp
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-7">
        <div class="max-w-7xl mx-auto space-y-6">
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Stok Barang</h1>
                    <p class="text-sm text-slate-500 mt-1">Pantau dan kelola ketersediaan produk secara real-time.</p>
                </div>

                @if ($canManageProducts)
                    <button type="button"
                            onclick="openAddProductModal()"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-md shadow-orange-500/20 transition self-start cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Produk
                    </button>
                @else
                    <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold self-start">
                        Mode Pantau Stok (Tambah/ubah produk oleh Admin)
                    </span>
                @endif
            </div>

            <!-- KPI Summary Cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </span>
                        Total Varian Produk
                    </div>
                    <div class="text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">{{ $totalProducts }}</div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-500 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </span>
                        Total Unit Stok
                    </div>
                    <div class="text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">{{ $totalStockUnits }}</div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                        Hampir Habis
                    </div>
                    <div class="text-3xl font-extrabold text-orange-500 mt-3 tabular-nums">{{ $lowStockCount }}</div>
                </div>

                <div class="bg-white rounded-2xl border border-rose-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                        Stok Habis
                    </div>
                    <div class="text-3xl font-extrabold text-rose-600 mt-3 tabular-nums">{{ $outOfStockCount }}</div>
                    <p class="mt-1 text-xs text-slate-500">Produk perlu di-restok</p>
                </div>

            </div>

            <!-- Filter Pills & Search -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $statusTabs = [
                            ['key' => 'semua', 'label' => 'Semua', 'activeClass' => 'bg-slate-900 text-white', 'idleClass' => 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'],
                            ['key' => 'tersedia', 'label' => 'Tersedia', 'activeClass' => 'bg-emerald-600 text-white', 'idleClass' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100'],
                            ['key' => 'menipis', 'label' => 'Menipis', 'activeClass' => 'bg-amber-500 text-white', 'idleClass' => 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100'],
                            ['key' => 'habis', 'label' => 'Habis', 'activeClass' => 'bg-rose-600 text-white', 'idleClass' => 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100'],
                        ];
                    @endphp
                    @foreach ($statusTabs as $tab)
                        <a href="{{ route('products.index', array_filter(['status' => $tab['key'], 'search' => $search])) }}"
                           class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition {{ $statusFilter === $tab['key'] ? $tab['activeClass'] : $tab['idleClass'] }}">
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('products.index') }}" class="relative w-full md:w-72">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari produk..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                </form>
            </div>

            <!-- Products Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">No</th>
                                <th class="py-3.5 px-4">Nama Produk</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4">Harga</th>
                                <th class="py-3.5 px-4 text-center">Stok</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                @if ($canManageProducts)
                                    <th class="py-3.5 px-5 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($products as $index => $product)
                                @php
                                    $status = $product->stockStatus($lowThreshold);
                                    $badgeClass = match ($status) {
                                        'Habis' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'Menipis' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    };
                                    $imgUrl = $product->imageUrl();
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3.5 px-5 font-semibold text-slate-500 tabular-nums">{{ $index + 1 }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                                                @if ($imgUrl)
                                                    <img src="{{ $imgUrl }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <span class="font-bold text-slate-800">{{ $product->nama_produk }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500">{{ $product->kategori }}</td>
                                    <td class="py-3.5 px-4 font-bold text-slate-800 tabular-nums">Rp {{ number_format((float) $product->harga, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-center font-bold text-slate-800 tabular-nums">{{ $product->stok }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="inline-flex px-3 py-1 rounded-full border text-xs font-bold {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    @if ($canManageProducts)
                                        <td class="py-3.5 px-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button"
                                                        onclick="openRestockModal({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->nama_produk) }}, {{ $product->stok }})"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold transition cursor-pointer"
                                                        title="Tambah Stok">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                    Stok
                                                </button>
                                                <a href="{{ route('products.edit', $product) }}"
                                                   class="p-2 rounded-lg border border-slate-200 text-slate-500 hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50 transition"
                                                   title="Edit Produk">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ addslashes($product->nama_produk) }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-2 rounded-lg border border-slate-200 text-slate-500 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 transition cursor-pointer"
                                                            title="Hapus Produk">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $canManageProducts ? 7 : 6 }}" class="py-14 text-center text-slate-400">
                                        <p class="text-sm font-semibold text-slate-500">Belum ada produk sesuai filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    @if ($canManageProducts)
        <!-- Modal Tambah Stok (Restock) -->
        <div id="restock-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
            <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Tambah Stok Produk</h3>
                        <p id="restock-product-info" class="text-xs text-slate-500 mt-0.5"></p>
                    </div>
                    <button type="button" onclick="closeRestockModal()" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>

                <form id="restock-form" method="POST" action="" class="space-y-4">
                    @csrf
                    <div>
                        <label for="tambah_stok" class="block text-sm font-bold text-slate-700 mb-1.5">Jumlah Stok Masuk</label>
                        <input id="tambah_stok"
                               name="tambah_stok"
                               type="number"
                               min="1"
                               max="10000"
                               value="10"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-base font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        <div class="grid grid-cols-4 gap-2 mt-2.5">
                            @foreach ([5, 10, 20, 50] as $qtyPreset)
                                <button type="button"
                                        onclick="document.getElementById('tambah_stok').value = {{ $qtyPreset }}"
                                        class="py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:border-orange-300 hover:text-orange-600 cursor-pointer">
                                    +{{ $qtyPreset }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" onclick="closeRestockModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 cursor-pointer">
                            Simpan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Tambah Produk Baru -->
        <div id="add-product-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl border border-slate-200 p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Tambah Produk Baru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Produk baru akan langsung tampil di halaman Kasir siswa.</p>
                    </div>
                    <button type="button" onclick="closeAddProductModal()" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="modal_nama_produk" class="block text-sm font-bold text-slate-700 mb-1">Nama Produk</label>
                        <input id="modal_nama_produk" type="text" name="nama_produk" required placeholder="cth: Donut Cokelat"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="modal_kategori" class="block text-sm font-bold text-slate-700 mb-1">Kategori</label>
                        <select id="modal_kategori" name="kategori" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Paket Hemat">Paket Hemat</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="modal_harga" class="block text-sm font-bold text-slate-700 mb-1">Harga (Rp)</label>
                            <input id="modal_harga" type="number" name="harga" min="0" required placeholder="5000"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>
                        <div>
                            <label for="modal_stok" class="block text-sm font-bold text-slate-700 mb-1">Stok Awal</label>
                            <input id="modal_stok" type="number" name="stok" min="0" value="10" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>
                    </div>

                    <div>
                        <label for="modal_gambar" class="block text-sm font-bold text-slate-700 mb-1">Upload Gambar (Opsional)</label>
                        <input id="modal_gambar" type="file" name="gambar" accept="image/*"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-600">
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" onclick="closeAddProductModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 cursor-pointer">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@if ($canManageProducts)
@push('scripts')
<script>
    @if ($outOfStockCount > 0)
        window.alert({{ \Illuminate\Support\Js::from($outOfStockCount . ' produk stoknya habis. Segera lakukan restok.') }});
    @endif

    const restockModal = document.getElementById('restock-modal');
    const restockForm = document.getElementById('restock-form');
    const restockInfo = document.getElementById('restock-product-info');
    const addProductModal = document.getElementById('add-product-modal');

    function openRestockModal(productId, productName, currentStock) {
        if (!restockModal || !restockForm) return;
        restockForm.action = `/products/${productId}/restock`;
        if (restockInfo) {
            restockInfo.textContent = `${productName} • Stok saat ini: ${currentStock} unit`;
        }
        restockModal.classList.remove('hidden');
        restockModal.classList.add('flex');
    }

    function closeRestockModal() {
        if (!restockModal) return;
        restockModal.classList.add('hidden');
        restockModal.classList.remove('flex');
    }

    function openAddProductModal() {
        if (!addProductModal) return;
        addProductModal.classList.remove('hidden');
        addProductModal.classList.add('flex');
    }

    function closeAddProductModal() {
        if (!addProductModal) return;
        addProductModal.classList.add('hidden');
        addProductModal.classList.remove('flex');
    }
</script>
@endpush
@endif
