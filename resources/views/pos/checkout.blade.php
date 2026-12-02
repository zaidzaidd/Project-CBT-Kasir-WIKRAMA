@extends('layouts.app')

@section('title', 'Pembayaran')

@section('header-left')
    <div class="flex items-center gap-3">
        <a href="{{ route('kasir.index') }}" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="Kembali ke Kasir">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-lg font-extrabold text-slate-900">Pembayaran</h2>
    </div>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-extrabold text-slate-900">Pembayaran</h1>
                    <span class="px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-orange-600 text-xs font-bold">
                        {{ $cart['item_count'] }} item
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">Pastikan nominal uang yang diterima dari pelanggan sesuai dengan total belanja.</p>
            </div>

            <form action="{{ route('kasir.pay') }}" method="POST" id="payment-form" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                @csrf

                <!-- Left Payment Calculator Card -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                        <!-- Total Belanja -->
                        <div class="rounded-2xl bg-orange-50/70 border border-orange-100 p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-orange-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-orange-500/25">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Belanja</div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums mt-0.5">
                                    Rp {{ number_format($cart['total'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <!-- Uang Diterima -->
                        <div id="cash-input-section">
                            <label for="uang_diterima" class="block text-sm font-bold text-slate-700 mb-2">Uang Diterima (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-500 font-bold text-lg">Rp</span>
                                <input id="uang_diterima"
                                       name="uang_diterima"
                                       type="number"
                                       min="0"
                                       step="500"
                                       value="{{ old('uang_diterima', (int) $cart['total']) }}"
                                       required
                                       class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-orange-300 bg-white text-xl font-extrabold text-slate-900 tabular-nums focus:outline-none focus:ring-4 focus:ring-orange-500/15 focus:border-orange-500 transition">
                            </div>

                            <!-- Quick Cash Buttons -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mt-3">
                                @php
                                    $exact = (int) $cart['total'];
                                    $presets = array_unique([$exact, 20000, 50000, 100000]);
                                @endphp
                                @foreach ([
                                    ['label' => 'Uang Pas', 'value' => $exact],
                                    ['label' => 'Rp 20.000', 'value' => 20000],
                                    ['label' => 'Rp 50.000', 'value' => 50000],
                                    ['label' => 'Rp 100.000', 'value' => 100000],
                                ] as $preset)
                                    <button type="button"
                                            data-preset="{{ $preset['value'] }}"
                                            onclick="setCashAmount({{ $preset['value'] }})"
                                            class="quick-cash-btn py-2.5 px-3 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm font-bold text-slate-700 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer">
                                        {{ $preset['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Kembalian -->
                        <div id="change-box" class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-4">
                            <div id="change-icon" class="w-11 h-11 rounded-xl bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div id="change-label" class="text-xs font-semibold text-emerald-700 uppercase tracking-wide">Kembalian</div>
                                <div id="change-amount" class="text-2xl font-extrabold text-emerald-700 tabular-nums mt-0.5">Rp 0</div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items Preview -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <h3 class="text-sm font-bold text-slate-800 mb-3">Ringkasan Pesanan</h3>
                        <div class="divide-y divide-slate-100">
                            @foreach ($cart['items'] as $item)
                                <div class="py-2.5 flex items-center justify-between text-sm">
                                    <div>
                                        <span class="font-semibold text-slate-800">{{ $item['nama_produk'] }}</span>
                                        <span class="text-slate-400 ml-1.5">× {{ $item['qty'] }}</span>
                                    </div>
                                    <span class="font-bold text-slate-700 tabular-nums">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Payment Options Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5 sticky top-6">
                        <div>
                            <label for="metode_pembayaran" class="block text-sm font-bold text-slate-700 mb-2">Metode Pembayaran</label>
                            <select id="metode_pembayaran"
                                    name="metode_pembayaran"
                                    onchange="handleMethodChange()"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-orange-300 bg-orange-50/40 text-sm font-bold text-slate-800 focus:outline-none focus:ring-4 focus:ring-orange-500/15 focus:border-orange-500 transition">
                                <option value="Cash" @selected(old('metode_pembayaran', 'Cash') === 'Cash')>Tunai / Cash</option>
                                <option value="QRIS" @selected(old('metode_pembayaran') === 'QRIS')>QRIS</option>
                                <option value="Transfer" @selected(old('metode_pembayaran') === 'Transfer')>Transfer Bank</option>
                            </select>
                        </div>

                        <div>
                            <label for="kategori_pelanggan" class="block text-sm font-bold text-slate-700 mb-2">Kategori Pelanggan</label>
                            <select id="kategori_pelanggan"
                                    name="kategori_pelanggan"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                                <option value="Siswa / Guru / Tamu" @selected(old('kategori_pelanggan') === 'Siswa / Guru / Tamu')>Siswa / Guru / Tamu</option>
                                <option value="Siswa" @selected(old('kategori_pelanggan') === 'Siswa')>Siswa</option>
                                <option value="Guru / Staf" @selected(old('kategori_pelanggan') === 'Guru / Staf')>Guru / Staf</option>
                                <option value="Tamu" @selected(old('kategori_pelanggan') === 'Tamu')>Tamu</option>
                            </select>
                        </div>

                        <div id="non-cash-note" class="hidden rounded-xl bg-sky-50 border border-sky-200 px-4 py-3 text-xs font-medium text-sky-700">
                            Untuk pembayaran non-tunai, nominal diterima otomatis disesuaikan dengan total belanja.
                        </div>

                        <div class="pt-2 grid grid-cols-5 gap-3">
                            <a href="{{ route('kasir.index') }}"
                               class="col-span-2 py-3.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm text-center transition">
                                Batal
                            </a>
                            <button type="submit"
                                    id="submit-payment-btn"
                                    class="col-span-3 py-3.5 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span>Selesaikan Transaksi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection

@push('scripts')
<script>
    const orderTotal = {{ (int) round($cart['total']) }};
    const cashInput = document.getElementById('uang_diterima');
    const methodSelect = document.getElementById('metode_pembayaran');
    const changeBox = document.getElementById('change-box');
    const changeLabel = document.getElementById('change-label');
    const changeAmount = document.getElementById('change-amount');
    const changeIcon = document.getElementById('change-icon');
    const submitBtn = document.getElementById('submit-payment-btn');
    const nonCashNote = document.getElementById('non-cash-note');

    function formatRp(num) {
        return 'Rp ' + Math.abs(Math.round(num)).toLocaleString('id-ID');
    }

    function highlightPresetButtons(val) {
        document.querySelectorAll('.quick-cash-btn').forEach((btn) => {
            const preset = Number(btn.dataset.preset);
            const active = preset === Number(val);
            btn.className = 'quick-cash-btn py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold transition cursor-pointer ' + (
                active
                    ? 'bg-orange-500 border border-orange-500 text-white shadow-sm shadow-orange-500/25'
                    : 'border border-slate-200 bg-white text-slate-700 hover:border-orange-300 hover:text-orange-600'
            );
        });
    }

    function updateChangeCalculation() {
        const method = methodSelect.value;
        const paid = Number(cashInput.value || 0);
        highlightPresetButtons(paid);

        if (method !== 'Cash') {
            changeBox.className = 'rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-4';
            changeLabel.className = 'text-xs font-semibold text-emerald-700 uppercase tracking-wide';
            changeLabel.textContent = 'Kembalian';
            changeAmount.className = 'text-2xl font-extrabold text-emerald-700 tabular-nums mt-0.5';
            changeAmount.textContent = 'Rp 0';
            changeIcon.className = 'w-11 h-11 rounded-xl bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0';
            submitBtn.disabled = false;
            return;
        }

        const diff = paid - orderTotal;
        if (diff < 0) {
            changeBox.className = 'rounded-2xl bg-rose-50 border border-rose-200 p-4 flex items-center gap-4';
            changeLabel.className = 'text-xs font-semibold text-rose-700 uppercase tracking-wide';
            changeLabel.textContent = 'Nominal Kurang';
            changeAmount.className = 'text-2xl font-extrabold text-rose-700 tabular-nums mt-0.5';
            changeAmount.textContent = '-' + formatRp(diff);
            changeIcon.className = 'w-11 h-11 rounded-xl bg-rose-500/15 text-rose-600 flex items-center justify-center shrink-0';
            submitBtn.disabled = true;
        } else {
            changeBox.className = 'rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-4';
            changeLabel.className = 'text-xs font-semibold text-emerald-700 uppercase tracking-wide';
            changeLabel.textContent = 'Kembalian';
            changeAmount.className = 'text-2xl font-extrabold text-emerald-700 tabular-nums mt-0.5';
            changeAmount.textContent = formatRp(diff);
            changeIcon.className = 'w-11 h-11 rounded-xl bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0';
            submitBtn.disabled = false;
        }
    }

    function setCashAmount(val) {
        if (methodSelect.value !== 'Cash') {
            methodSelect.value = 'Cash';
            handleMethodChange();
        }
        cashInput.value = val;
        updateChangeCalculation();
    }

    function handleMethodChange() {
        const isCash = methodSelect.value === 'Cash';
        nonCashNote.classList.toggle('hidden', isCash);
        cashInput.readOnly = !isCash;
        if (!isCash) {
            cashInput.value = orderTotal;
        }
        updateChangeCalculation();
    }

    cashInput.addEventListener('input', updateChangeCalculation);
    handleMethodChange();
</script>
@endpush
