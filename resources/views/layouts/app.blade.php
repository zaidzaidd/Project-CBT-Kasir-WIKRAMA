<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings['nama_toko'] ?? 'Kasir Pemasaran') - {{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 min-h-screen">
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', $user?->name ?? 'K1'))
            ->filter()
            ->map(fn (string $part): string => strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');
        if (strlen($initials) < 2 && $user) {
            $initials = strtoupper(mb_substr($user->username ?? 'K1', 0, 2));
        }
    @endphp

    <div class="flex min-h-screen lg:h-screen lg:overflow-hidden">
        <!-- Mobile Sidebar Backdrop -->
        <div id="mobile-sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden"></div>

        <!-- Dark Navy Sidebar -->
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0F172A] text-white flex flex-col justify-between shrink-0 transform -translate-x-full transition-transform duration-200 lg:static lg:translate-x-0">
            <div>
                <!-- Brand -->
                <div class="px-5 py-6 flex items-center justify-between border-b border-slate-800/80">
                    <a href="{{ route('kasir.index') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center shadow-lg shadow-orange-500/25 shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-extrabold tracking-wider uppercase text-white leading-tight">WIKRAMA</div>
                            <div class="text-[11px] text-slate-400 font-medium leading-tight mt-0.5">{{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}</div>
                        </div>
                    </a>
                    <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="px-3 py-5 space-y-1.5">
                    @php
                        $isAdmin = $user?->isAdmin() ?? false;
                        $navItems = [
                            [
                                'label' => 'Kasir',
                                'route' => 'kasir.index',
                                'visible' => true,
                                'active' => request()->routeIs('kasir.*'),
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
                            ],
                            [
                                'label' => 'Laporan Harian',
                                'route' => 'laporan.index',
                                'visible' => true,
                                'active' => request()->routeIs('laporan.*'),
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                            ],
                            [
                                'label' => 'Stok Barang',
                                'route' => 'products.index',
                                'visible' => true,
                                'active' => request()->routeIs('products.*'),
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
                            ],
                            [
                                'label' => 'Profil Siswa',
                                'route' => 'profil.index',
                                'visible' => ! $isAdmin,
                                'active' => request()->routeIs('profil.*'),
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
                            ],
                            [
                                'label' => 'Pengaturan',
                                'route' => 'pengaturan.index',
                                'visible' => $isAdmin,
                                'active' => request()->routeIs('pengaturan.*'),
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                            ],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        @if ($item['visible'])
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition {{ $item['active'] ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    {!! $item['icon'] !!}
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>

            <!-- Cashier / Admin Profile & Logout -->
            <div class="p-4 border-t border-slate-800/80">
                <div class="bg-slate-800/70 border border-slate-700/60 rounded-xl p-3 flex items-center justify-between gap-2">
                    <a href="{{ route('profil.index') }}" class="flex items-center gap-3 min-w-0 group" title="Buka Profil">
                        <div class="w-9 h-9 rounded-full bg-orange-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-white truncate group-hover:text-orange-400 transition">{{ $user?->name ?? 'Pengguna' }}</div>
                            <div class="text-[11px] text-slate-400 truncate">
                                {{ $user?->role ?? 'Siswa' }}{{ $user?->nis ? ' • NIS ' . $user->nis : '' }}
                            </div>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" title="Keluar">
                        @csrf
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-700/60 transition cursor-pointer" aria-label="Logout">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0 lg:overflow-hidden">
            <!-- Top Bar -->
            <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-6 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    @yield('header-left')
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <span id="live-date" class="hidden sm:inline text-xs font-medium text-slate-500">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                    <span id="live-clock" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold tabular-nums">
                        {{ now()->format('H:i') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Online
                    </span>
                </div>
            </header>

            <!-- Flash Banners -->
            @if (session('success') || session('error') || $errors->any())
                <div class="px-4 lg:px-6 pt-4 shrink-0">
                    @if (session('success'))
                        <div class="mb-2 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            <span>{{ session('success') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold">✕</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-2 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                            <span>{{ session('error') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-xs font-bold">✕</button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        (function updateLiveClock() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            function refresh() {
                const now = new Date();
                const dateEl = document.getElementById('live-date');
                const clockEl = document.getElementById('live-clock');
                if (dateEl) {
                    dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                }
                if (clockEl) {
                    const hh = String(now.getHours()).padStart(2, '0');
                    const mm = String(now.getMinutes()).padStart(2, '0');
                    clockEl.textContent = `${hh}:${mm}`;
                }
            }

            refresh();
            setInterval(refresh, 15000);
        })();
    </script>
    @stack('scripts')
</body>
</html>
