<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $transaction->kode_transaksi }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 py-8 px-4 text-slate-800">
    <div class="max-w-sm mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="text-center border-b border-dashed border-slate-300 pb-4">
            <img src="{{ asset('images/Logo.png') }}"
                 alt="Logo Wikrama"
                 class="h-12 w-auto mx-auto mb-2 object-contain">
            <h1 class="text-lg font-extrabold text-slate-900">{{ $settings['nama_toko'] ?? 'Kasir Pemasaran' }}</h1>
            <p class="text-xs text-slate-500">{{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $transaction->created_at->format('d/m/Y H:i') }} • Kasir: {{ $transaction->kasir_name }}</p>
        </div>

        <div class="py-3 border-b border-dashed border-slate-300 text-xs space-y-1">
            <div class="flex justify-between">
                <span class="text-slate-500">No. Transaksi</span>
                <span class="font-bold">{{ $transaction->kode_transaksi }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Pelanggan</span>
                <span>{{ $transaction->kategori_pelanggan }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Pembayaran</span>
                <span>{{ $transaction->metode_pembayaran }}</span>
            </div>
        </div>

        <div class="py-3 border-b border-dashed border-slate-300 space-y-2 text-xs">
            @foreach ($transaction->items as $item)
                <div>
                    <div class="font-semibold text-slate-800">{{ $item->nama_produk }}</div>
                    <div class="flex justify-between text-slate-500">
                        <span>{{ $item->qty }} × Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="py-3 space-y-1.5 text-xs">
            <div class="flex justify-between text-slate-500">
                <span>Subtotal</span>
                <span>Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if ((float) $transaction->pajak > 0)
                <div class="flex justify-between text-slate-500">
                    <span>Pajak</span>
                    <span>Rp {{ number_format((float) $transaction->pajak, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-1 border-t border-slate-200">
                <span>Total</span>
                <span>Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>Diterima</span>
                <span>Rp {{ number_format((float) $transaction->uang_diterima, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-bold text-emerald-700">
                <span>Kembalian</span>
                <span>Rp {{ number_format((float) $transaction->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-slate-300 pt-4 text-center text-[11px] text-slate-500">
            {{ $settings['struk_footer'] ?? 'Terima kasih telah berbelanja!' }}
        </div>

        <div class="no-print mt-5 flex gap-2">
            <button type="button" onclick="window.print()" class="flex-1 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold cursor-pointer">
                Cetak Struk
            </button>
            <a href="{{ route('kasir.index') }}" class="py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                Tutup
            </a>
        </div>
    </div>
</body>
</html>
