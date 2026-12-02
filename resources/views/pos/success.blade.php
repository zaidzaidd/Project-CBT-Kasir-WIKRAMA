@extends('layouts.app')

@section('title', 'Transaksi Berhasil')

@section('header-left')
    <h2 class="text-lg font-extrabold text-slate-900">Transaksi Berhasil</h2>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-6 lg:p-10 flex items-center justify-center">
        <div class="w-full max-w-md flex flex-col items-center text-center">
            <!-- Success Checkmark -->
            <div class="w-16 h-16 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-500/30 mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-900">Transaksi Berhasil</h1>
            <p class="text-sm text-slate-500 mt-1">Pembayaran telah selesai diproses.</p>

            <!-- Summary Card -->
            <div class="w-full bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mt-6 text-left space-y-3.5">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">No. Transaksi</span>
                    <button type="button"
                            onclick="copyTrxCode('{{ $transaction->kode_transaksi }}')"
                            class="inline-flex items-center gap-1.5 font-bold text-slate-900 hover:text-orange-600 cursor-pointer"
                            title="Salin Nomor Transaksi">
                        <span>#{{ $transaction->kode_transaksi }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Tanggal</span>
                    <span class="font-semibold text-slate-800">{{ $transaction->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Metode &amp; Pelanggan</span>
                    <span class="font-semibold text-slate-800">{{ $transaction->metode_pembayaran }} • {{ $transaction->kategori_pelanggan }}</span>
                </div>

                <div class="border-t border-dashed border-slate-200 pt-3.5 space-y-2.5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">Total Belanja</span>
                        <span class="font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">Uang Diterima</span>
                        <span class="font-semibold text-slate-700 tabular-nums">Rp {{ number_format((float) $transaction->uang_diterima, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Kembalian
                    </span>
                    <span class="text-lg font-extrabold text-emerald-700 tabular-nums">
                        Rp {{ number_format((float) $transaction->kembalian, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="w-full flex flex-wrap items-center justify-center gap-3 mt-6">
                <a href="{{ route('kasir.index') }}"
                   class="flex-1 min-w-[150px] py-3 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition">
                    Transaksi Baru
                </a>
                <a href="{{ route('kasir.receipt', $transaction) }}"
                   target="_blank"
                   class="py-3 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Struk
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="py-3 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                    Lihat Laporan
                </a>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script>
    function copyTrxCode(code) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(code);
        }
    }
</script>
@endpush
