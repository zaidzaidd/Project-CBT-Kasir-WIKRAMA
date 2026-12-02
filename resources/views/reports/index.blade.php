@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('header-left')
    <h2 class="text-lg font-extrabold text-slate-900">Laporan Harian</h2>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-7">
        <div class="max-w-7xl mx-auto space-y-6">
            <!-- Page Heading -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">
                        Rekap Penjualan {{ $selectedDate === now()->toDateString() ? 'Hari Ini' : '' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $parsedDate->locale('id')->translatedFormat('l, d F Y') }}
                    </p>
                </div>

                <a href="{{ route('laporan.export', ['tanggal' => $selectedDate]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold shadow-xs transition self-start">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export CSV
                </a>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <input type="date"
                           name="tanggal"
                           value="{{ $selectedDate }}"
                           onchange="this.form.submit()"
                           class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">

                    <select name="produk"
                            onchange="this.form.submit()"
                            class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        <option value="all" @selected($selectedProduct === 'all')>Semua Produk</option>
                        @foreach ($productOptions as $productName)
                            <option value="{{ $productName }}" @selected($selectedProduct === $productName)>{{ $productName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="relative w-full md:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari transaksi atau produk..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                </div>
            </form>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Total Omzet -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        Total Omzet
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </div>
                    <div class="mt-2 text-xs font-semibold {{ $omzetGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $omzetGrowth >= 0 ? '+' : '' }}{{ $omzetGrowth }}% dari kemarin
                    </div>
                </div>

                <!-- Total Transaksi -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-500 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </span>
                        Total Transaksi
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">
                        {{ $totalTransaksi }}
                    </div>
                    <div class="mt-2 text-xs font-semibold text-emerald-600">
                        {{ $totalItemTerjual }} item terjual
                    </div>
                </div>

                <!-- Produk Terlaris -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </span>
                        Produk Terlaris
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 truncate">
                        {{ $topProduct?->nama_produk ?? '-' }}
                    </div>
                    <div class="mt-2 text-xs font-semibold text-emerald-600">
                        {{ $topProduct ? $topProduct->total_qty . ' pcs terjual' : 'Belum ada penjualan' }}
                    </div>
                </div>
            </div>

            <!-- Sales Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">No</th>
                                <th class="py-3.5 px-4">Waktu</th>
                                <th class="py-3.5 px-4">Nama Produk</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4">Harga</th>
                                <th class="py-3.5 px-4 text-center">Qty</th>
                                <th class="py-3.5 px-4">Subtotal</th>
                                <th class="py-3.5 px-5 text-center">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($saleItems as $index => $item)
                                @php
                                    $method = $item->transaction?->metode_pembayaran ?? 'Cash';
                                    $badgeClass = match ($method) {
                                        'QRIS' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Transfer' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3.5 px-5 font-semibold text-slate-500 tabular-nums">{{ $index + 1 }}</td>
                                    <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                        <div>{{ $item->transaction?->created_at?->format('H:i') ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-400">#{{ $item->transaction?->kode_transaksi }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $item->nama_produk }}</td>
                                    <td class="py-3.5 px-4 text-slate-500">{{ $item->kategori }}</td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-700 tabular-nums">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-center font-bold text-slate-800 tabular-nums">{{ $item->qty }}</td>
                                    <td class="py-3.5 px-4 font-extrabold text-orange-500 tabular-nums">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-flex px-3 py-1 rounded-full border text-xs font-bold {{ $badgeClass }}">
                                            {{ $method }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-14 text-center text-slate-400">
                                        <p class="text-sm font-semibold text-slate-500">Belum ada transaksi tercatat pada tanggal ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection
