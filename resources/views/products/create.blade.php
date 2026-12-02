@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('header-left')
    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-lg font-extrabold text-slate-900">Tambah Produk</h2>
    </div>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-8">
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900">Tambah Produk Baru</h1>
                <p class="text-sm text-slate-500 mt-1">Lengkapi data produk untuk ditambahkan ke katalog kasir dan stok.</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nama_produk" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Produk</label>
                        <input id="nama_produk"
                               type="text"
                               name="nama_produk"
                               value="{{ old('nama_produk') }}"
                               placeholder="cth: Donut Cokelat"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="kategori" class="block text-sm font-bold text-slate-700 mb-1.5">Kategori</label>
                        <select id="kategori"
                                name="kategori"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                            <option value="Makanan" @selected(old('kategori') === 'Makanan')>Makanan</option>
                            <option value="Minuman" @selected(old('kategori') === 'Minuman')>Minuman</option>
                            <option value="Paket Hemat" @selected(old('kategori') === 'Paket Hemat')>Paket Hemat</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="harga" class="block text-sm font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                            <input id="harga"
                                   type="number"
                                   name="harga"
                                   min="0"
                                   value="{{ old('harga') }}"
                                   placeholder="5000"
                                   required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>
                        <div>
                            <label for="stok" class="block text-sm font-bold text-slate-700 mb-1.5">Stok Awal</label>
                            <input id="stok"
                                   type="number"
                                   name="stok"
                                   min="0"
                                   value="{{ old('stok', 10) }}"
                                   required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>
                    </div>

                    <div>
                        <label for="gambar" class="block text-sm font-bold text-slate-700 mb-1.5">Upload Gambar Produk (Opsional)</label>
                        <input id="gambar"
                               type="file"
                               name="gambar"
                               accept="image/*"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100">
                    </div>

                    <div class="pt-3 flex items-center gap-3">
                        <button type="submit" class="px-6 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                            Simpan Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
