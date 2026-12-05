<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Khusus Admin - {{ $settings['nama_toko'] ?? 'Kasir Pemasaran' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-slate-800">
    <div class="min-h-screen grid lg:grid-cols-2">
        <!-- Left Hero Panel -->
        <div
            class="relative overflow-hidden bg-[#0F172A] text-white p-8 sm:p-12 lg:p-14 flex flex-col justify-between min-h-[320px]">
            <img src="{{ asset('images/login-sekolah.jpg') }}" alt="Kampus SMK Wikrama Bogor"
                class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-b from-[#13182B]/70 via-[#181E35]/60 to-[#111528]/82"></div>

            <!-- Top Brand -->
            <div class="relative z-10 flex items-center gap-3">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo Wikrama"
                    class="h-10 w-auto rounded-lg bg-white p-1 object-contain">
                <div>
                    <div class="text-sm font-extrabold tracking-wider uppercase text-white leading-tight">WIKRAMA</div>
                    <div class="text-xs text-slate-300 leading-tight">
                        {{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}</div>
                </div>
            </div>

            <!-- Center Hero -->
            <div class="relative z-10 my-10 lg:my-0 max-w-lg">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-500/20 border border-orange-400/30 text-orange-300 text-xs font-bold uppercase tracking-wider mb-4">
                    Portal Khusus Admin
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    <span class="text-orange-500">Kelola</span> <span class="text-white">Stok &amp; Produk</span>
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-200 leading-relaxed">
                    Akses khusus Admin unit pemasaran untuk menambahkan produk baru, mengisi stok barang, dan mengatur
                    sistem kasir.
                </p>
            </div>

            <!-- Bottom Feature Highlights -->
            <div class="relative z-10 grid grid-cols-3 gap-4 pt-6 border-t border-white/10">
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        STOK BARANG
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Tambah produk &amp; isi stok masuk</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        TERPISAH
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Tanpa NIS, khusus akun Admin</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        TERKENDALI
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Pantau omzet &amp; pengaturan toko</p>
                </div>
            </div>
        </div>

        <!-- Right Admin Login Form Panel -->
        <div class="flex items-center justify-center p-8 sm:p-12 lg:p-16 bg-white">
            <div class="w-full max-w-md">
                <!-- Role Switcher Tabs -->
                <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80 mb-7">
                    <a href="{{ route('login') }}"
                        class="py-2.5 px-3 rounded-xl text-slate-600 hover:text-slate-900 text-xs sm:text-sm font-bold text-center transition">
                        Siswa (Kasir)
                    </a>
                    <a href="{{ route('admin.login') }}"
                        class="py-2.5 px-3 rounded-xl bg-slate-900 text-white text-xs sm:text-sm font-bold text-center shadow-sm">
                        Login Admin
                    </a>
                </div>

                <div class="flex flex-col items-center text-center mb-7">
                    <div
                        class="w-12 h-12 rounded-2xl bg-slate-900 text-orange-400 flex items-center justify-center mb-4 shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Login Khusus Admin</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Hanya untuk akun Admin pengelola stok &amp; produk</p>
                </div>

                @if (session('success'))
                    <div
                        class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.attempt') }}" method="POST" autocomplete="off" class="space-y-5">
                    @csrf

                    <div>
                        <label for="admin-username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username
                            Admin</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                            <input id="admin-username" name="username" type="text" value="{{ old('username', '') }}"
                                placeholder="Masukkan username admin" autocomplete="off" required autofocus
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                        </div>
                    </div>

                    <div>
                        <label for="admin-password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kode
                            Sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input id="admin-password" name="password" type="password" value=""
                                placeholder="Masukkan kode sandi admin" autocomplete="new-password" required
                                class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                            <button type="button" onclick="toggleAdminPassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                aria-label="Tampilkan atau sembunyikan sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-semibold text-sm shadow-lg shadow-slate-900/15 flex items-center justify-center gap-2 transition cursor-pointer">
                        <span>Masuk sebagai Admin</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                <div class="mt-6 text-center text-xs text-slate-400">
                    Halaman ini khusus untuk akun Admin. Siswa bertugas sebagai kasir melalui tab <a
                        href="{{ route('login') }}" class="font-semibold text-orange-500 hover:text-orange-600">Siswa
                        (Kasir)</a>.
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminPassword() {
            const input = document.getElementById('admin-password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>
