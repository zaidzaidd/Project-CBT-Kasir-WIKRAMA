@extends('layouts.app')

@section('title', 'Pengaturan')

@section('header-left')
    <h2 class="text-lg font-extrabold text-slate-900">Pengaturan</h2>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-7">
        <div class="max-w-4xl mx-auto space-y-6">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Sistem Kasir</h1>
                <p class="text-sm text-slate-500 mt-1">Atur identitas unit usaha, perhitungan pajak, batas stok menipis, dan profil petugas kasir.</p>
            </div>

            <form action="{{ route('pengaturan.update') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                @csrf

                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                    <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Identitas &amp; Operasional Toko</h2>

                    <div>
                        <label for="nama_toko" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Unit Kasir</label>
                        <input id="nama_toko"
                               type="text"
                               name="nama_toko"
                               value="{{ old('nama_toko', $settings['nama_toko']) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="nama_sekolah" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Sekolah / Instansi</label>
                        <input id="nama_sekolah"
                               type="text"
                               name="nama_sekolah"
                               value="{{ old('nama_sekolah', $settings['nama_sekolah']) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="pajak_persen" class="block text-sm font-bold text-slate-700 mb-1.5">Pajak Transaksi (%)</label>
                            <input id="pajak_persen"
                                   type="number"
                                   step="0.5"
                                   min="0"
                                   max="50"
                                   name="pajak_persen"
                                   value="{{ old('pajak_persen', $settings['pajak_persen']) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>

                        <div>
                            <label for="ambang_stok_menipis" class="block text-sm font-bold text-slate-700 mb-1.5">Batas Stok Menipis</label>
                            <input id="ambang_stok_menipis"
                                   type="number"
                                   min="1"
                                   max="100"
                                   name="ambang_stok_menipis"
                                   value="{{ old('ambang_stok_menipis', $settings['ambang_stok_menipis']) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>
                    </div>

                    <div>
                        <label for="struk_footer" class="block text-sm font-bold text-slate-700 mb-1.5">Catatan Footer Struk</label>
                        <textarea id="struk_footer"
                                  name="struk_footer"
                                  rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">{{ old('struk_footer', $settings['struk_footer']) }}</textarea>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                        <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Profil Petugas Shift</h2>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wide text-slate-400 mb-1">Username</label>
                            <div class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-sm font-bold text-slate-600">
                                {{ $user?->username }}
                            </div>
                        </div>

                        <div>
                            <label for="cashier_name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Tampilan Kasir</label>
                            <input id="cashier_name"
                                   type="text"
                                   name="cashier_name"
                                   value="{{ old('cashier_name', $user?->name) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>

                        <div>
                            <label for="new_password" class="block text-sm font-bold text-slate-700 mb-1.5">Kode Sandi Baru (Opsional)</label>
                            <input id="new_password"
                                   type="password"
                                   name="new_password"
                                   placeholder="Kosongkan jika tidak ingin mengubah"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                            Simpan Pengaturan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection
