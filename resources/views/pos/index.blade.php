@extends('layouts.app')

@section('title', 'Kasir')

@section('header-left')
    <div class="relative w-full max-w-md">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </span>
        <input id="pos-search" type="text" value="{{ $searchQuery }}" placeholder="Cari produk..."
            class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
    </div>
@endsection

@section('content')
    <div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden">
        <!-- Left Product Catalog -->
        <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-7">
            <!-- Greeting -->
            <div class="mb-5">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    <span id="pos-greeting">Selamat pagi</span>, {{ auth()->user()->name ?? 'Kasir 01' }} 👋
                </h1>
                <p class="text-sm text-slate-500 mt-1">Silakan pilih produk untuk memulai transaksi baru.</p>
            </div>

            <!-- Category Tabs -->
            <div class="flex flex-wrap items-center gap-2 mb-6" id="category-tabs">
                @foreach ($categories as $category)
                    <button type="button" data-category="{{ $category }}"
                        onclick="selectCategory('{{ $category }}')"
                        class="category-pill px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition cursor-pointer {{ $activeCategory === $category ? 'bg-orange-500 text-white shadow-sm shadow-orange-500/25' : 'bg-white text-slate-600 border border-slate-200 hover:border-orange-300 hover:text-orange-600' }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            <!-- Live Toast -->
            <div id="pos-toast" class="hidden mb-4 rounded-xl px-4 py-2.5 text-sm font-medium"></div>

            <!-- Product Grid -->
            <div id="product-grid" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($products as $product)
                    @php
                        $isOut = $product->stok <= 0;
                        $imgUrl = $product->imageUrl();
                    @endphp
                    <div class="product-card group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs transition {{ $isOut ? 'opacity-65 cursor-not-allowed' : 'hover:border-orange-300 hover:shadow-md cursor-pointer' }}"
                        data-id="{{ $product->id }}" data-name="{{ strtolower($product->nama_produk) }}"
                        data-category="{{ $product->kategori }}" data-stok="{{ $product->stok }}"
                        @if (!$isOut) onclick="addToCart({{ $product->id }})" @endif>
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            @if ($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $product->nama_produk }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                            @endif

                            @if ($isOut)
                                <div class="absolute inset-0 bg-slate-900/50 flex items-center justify-center">
                                    <span
                                        class="px-3 py-1 rounded-full bg-rose-600 text-white text-xs font-bold uppercase tracking-wide">Stok
                                        Habis</span>
                                </div>
                            @elseif ($product->stok <= (int) ($settings['ambang_stok_menipis'] ?? 5))
                                <span
                                    class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-amber-500/90 text-white text-[10px] font-bold">
                                    Sisa {{ $product->stok }}
                                </span>
                            @endif
                        </div>

                        <div class="p-3.5 flex items-end justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-800 truncate">{{ $product->nama_produk }}</h3>
                                <div class="text-sm font-extrabold text-orange-500 mt-0.5">
                                    Rp {{ number_format((float) $product->harga, 0, ',', '.') }}
                                </div>
                            </div>

                            <button type="button" onclick="event.stopPropagation(); addToCart({{ $product->id }})"
                                @disabled($isOut) aria-label="Tambah {{ $product->nama_produk }}"
                                class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition {{ $isOut ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-orange-500 hover:bg-orange-600 text-white shadow-sm shadow-orange-500/30 cursor-pointer' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="empty-products" class="hidden py-16 text-center">
                <p class="text-sm font-semibold text-slate-500">Produk tidak ditemukan untuk pencarian atau kategori
                    tersebut.</p>
            </div>
        </main>

        <!-- Right Cart Panel -->
        <aside
            class="w-full lg:w-[350px] xl:w-[380px] bg-white border-t lg:border-t-0 lg:border-l border-slate-200 flex flex-col shrink-0">
            <!-- Cart Header -->
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Belanja</h2>
                    <span id="cart-badge"
                        class="px-2 py-0.5 rounded-full bg-orange-50 text-orange-600 border border-orange-200 text-xs font-bold tabular-nums">
                        {{ $cart['item_count'] }}
                    </span>
                </div>
                <button type="button" id="clear-cart-top" onclick="clearCart()"
                    class="text-xs font-bold text-orange-500 hover:text-orange-600 cursor-pointer {{ $cart['item_count'] === 0 ? 'hidden' : '' }}">
                    Hapus Semua
                </button>
            </div>

            <!-- Cart Items -->
            <div id="cart-items-container" class="flex-1 overflow-y-auto pos-scroll p-4 space-y-3 min-h-[200px]">
                @forelse ($cart['items'] as $item)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                        <div class="w-12 h-12 rounded-lg bg-white border border-slate-200 overflow-hidden shrink-0">
                            @if ($item['image_url'])
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['nama_produk'] }}"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-slate-800 truncate">{{ $item['nama_produk'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">@ Rp
                                {{ number_format($item['harga'], 0, ',', '.') }}</div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="updateCart({{ $item['product_id'] }}, 'decrement')"
                                class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-bold text-sm flex items-center justify-center cursor-pointer">−</button>
                            <span
                                class="w-6 text-center text-sm font-bold text-slate-800 tabular-nums">{{ $item['qty'] }}</span>
                            <button type="button" onclick="updateCart({{ $item['product_id'] }}, 'increment')"
                                class="w-7 h-7 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm flex items-center justify-center cursor-pointer">+</button>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center text-center py-10 text-slate-400">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.7"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-600">Daftar belanja masih kosong</p>
                        <p class="text-xs text-slate-400 mt-1">Klik produk di sebelah kiri untuk menambahkan.</p>
                    </div>
                @endforelse
            </div>

            <!-- Cart Summary & Actions -->
            <div class="p-5 border-t border-slate-200 bg-slate-50/70 space-y-4">
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Subtotal</span>
                        <span id="cart-subtotal" class="font-semibold text-slate-800 tabular-nums">Rp
                            {{ number_format($cart['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Pajak ({{ (int) $cart['pajak_persen'] }}%)</span>
                        <span id="cart-tax" class="font-semibold text-slate-800 tabular-nums">Rp
                            {{ number_format($cart['pajak'], 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                        <span class="font-bold text-slate-900">Total</span>
                        <span id="cart-total" class="text-xl font-extrabold text-orange-500 tabular-nums">Rp
                            {{ number_format($cart['total'], 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2.5">
                    <button type="button" id="cart-cancel-btn" onclick="clearCart()" @disabled($cart['item_count'] === 0)
                        class="col-span-2 py-3 px-3 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition cursor-pointer">
                        Batal
                    </button>
                    <a id="cart-checkout-btn" href="{{ route('kasir.checkout') }}"
                        class="col-span-3 py-3 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm text-center shadow-md shadow-orange-500/20 transition {{ $cart['item_count'] === 0 ? 'pointer-events-none opacity-50' : '' }}">
                        Proses &amp; Bayar
                    </a>
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let activeCategory = @json($activeCategory);

        (function setGreeting() {
            const hour = new Date().getHours();
            const el = document.getElementById('pos-greeting');
            if (!el) return;
            if (hour < 11) el.textContent = 'Selamat pagi';
            else if (hour < 15) el.textContent = 'Selamat siang';
            else if (hour < 18) el.textContent = 'Selamat sore';
            else el.textContent = 'Selamat malam';
        })();

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(Number(amount || 0)).toLocaleString('id-ID');
        }

        function showPosToast(message, isError = false) {
            const toast = document.getElementById('pos-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.className = 'mb-4 rounded-xl px-4 py-2.5 text-sm font-medium border ' + (
                isError ?
                'bg-rose-50 border-rose-200 text-rose-700' :
                'bg-emerald-50 border-emerald-200 text-emerald-700'
            );
            toast.classList.remove('hidden');
            clearTimeout(window.__posToastTimer);
            window.__posToastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
        }

        function filterProducts() {
            const query = (document.getElementById('pos-search')?.value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            cards.forEach((card) => {
                const name = card.dataset.name || '';
                const category = card.dataset.category || '';
                const matchesCategory = activeCategory === 'Semua' || category === activeCategory;
                const matchesQuery = query === '' || name.includes(query);

                if (matchesCategory && matchesQuery) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const emptyEl = document.getElementById('empty-products');
            if (emptyEl) {
                emptyEl.classList.toggle('hidden', visibleCount > 0);
            }
        }

        function selectCategory(category) {
            activeCategory = category;
            document.querySelectorAll('.category-pill').forEach((btn) => {
                const isSelected = btn.dataset.category === category;
                btn.className =
                    'category-pill px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition cursor-pointer ' +
                    (
                        isSelected ?
                        'bg-orange-500 text-white shadow-sm shadow-orange-500/25' :
                        'bg-white text-slate-600 border border-slate-200 hover:border-orange-300 hover:text-orange-600'
                    );
            });
            filterProducts();
        }

        document.getElementById('pos-search')?.addEventListener('input', filterProducts);
        filterProducts();

        function renderCart(cart) {
            const container = document.getElementById('cart-items-container');
            const badge = document.getElementById('cart-badge');
            const clearTop = document.getElementById('clear-cart-top');
            const subtotalEl = document.getElementById('cart-subtotal');
            const taxEl = document.getElementById('cart-tax');
            const totalEl = document.getElementById('cart-total');
            const cancelBtn = document.getElementById('cart-cancel-btn');
            const checkoutBtn = document.getElementById('cart-checkout-btn');

            if (badge) badge.textContent = cart.item_count;
            if (subtotalEl) subtotalEl.textContent = formatRupiah(cart.subtotal);
            if (taxEl) taxEl.textContent = formatRupiah(cart.pajak);
            if (totalEl) totalEl.textContent = formatRupiah(cart.total);

            const isEmpty = !cart.items || cart.items.length === 0;
            if (clearTop) clearTop.classList.toggle('hidden', isEmpty);
            if (cancelBtn) cancelBtn.disabled = isEmpty;
            if (checkoutBtn) {
                checkoutBtn.classList.toggle('pointer-events-none', isEmpty);
                checkoutBtn.classList.toggle('opacity-50', isEmpty);
            }

            if (!container) return;

            if (isEmpty) {
                container.innerHTML = `
                <div class="h-full flex flex-col items-center justify-center text-center py-10 text-slate-400">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-3">
                        <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-600">Daftar belanja masih kosong</p>
                    <p class="text-xs text-slate-400 mt-1">Klik produk di sebelah kiri untuk menambahkan.</p>
                </div>
            `;
                return;
            }

            container.innerHTML = cart.items.map((item) => `
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <div class="w-12 h-12 rounded-lg bg-white border border-slate-200 overflow-hidden shrink-0">
                    ${item.image_url ? `<img src="${item.image_url}" alt="${escapeHtml(item.nama_produk)}" class="w-full h-full object-cover">` : ''}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-bold text-slate-800 truncate">${escapeHtml(item.nama_produk)}</div>
                    <div class="text-xs text-slate-500 mt-0.5">@ ${formatRupiah(item.harga)}</div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" onclick="updateCart(${item.product_id}, 'decrement')"
                            class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-bold text-sm flex items-center justify-center cursor-pointer">−</button>
                    <span class="w-6 text-center text-sm font-bold text-slate-800 tabular-nums">${item.qty}</span>
                    <button type="button" onclick="updateCart(${item.product_id}, 'increment')"
                            class="w-7 h-7 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm flex items-center justify-center cursor-pointer">+</button>
                </div>
            </div>
        `).join('');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function postCart(url, payload) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                showPosToast(data.message || 'Gagal memperbarui keranjang.', true);
            }
            if (data.cart) {
                renderCart(data.cart);
            }
        }

        function addToCart(productId) {
            postCart(@json(route('kasir.cart.add')), {
                product_id: productId,
                qty: 1
            });
        }

        function updateCart(productId, action) {
            postCart(@json(route('kasir.cart.update')), {
                product_id: productId,
                action: action
            });
        }

        function clearCart() {
            postCart(@json(route('kasir.cart.clear')), {});
        }
    </script>
@endpush
