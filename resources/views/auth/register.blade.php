<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa Kasir - {{ $settings['nama_toko'] ?? 'Kasir Pemasaran' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800">
    <div class="min-h-screen grid lg:grid-cols-2">
        <!-- Left Hero Panel -->
        <div class="relative overflow-hidden bg-[#0F172A] text-white p-8 sm:p-12 lg:p-14 flex flex-col justify-between min-h-[300px]">
            <img src="{{ asset('images/wikrama-campus.jpg') }}"
                 alt="Kampus SMK Wikrama Bogor"
                 class="absolute inset-0 w-full h-full object-cover opacity-35">
            <div class="absolute inset-0 bg-gradient-to-br from-[#090F1D]/90 via-[#0F172A]/80 to-[#1E293B]/90"></div>

            <!-- Top Brand -->
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center shadow-lg shadow-orange-500/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-extrabold tracking-wider uppercase text-white leading-tight">WIKRAMA</div>
                    <div class="text-xs text-slate-300 leading-tight">{{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}</div>
                </div>
            </div>

            <!-- Center Hero -->
            <div class="relative z-10 my-10 lg:my-0 max-w-lg">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    <span class="text-white">Daftar</span> <span class="text-orange-500">Kasir Siswa</span>
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                    Buat akun kasir menggunakan NIS sekolah untuk mencatat transaksi penjualan siswa Pemasaran {{ $settings['nama_sekolah'] ?? 'SMK Wikrama Bogor' }}.
                </p>
            </div>

            <!-- Bottom Feature Highlights -->
            <div class="relative z-10 grid grid-cols-3 gap-4 pt-6 border-t border-white/10">
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        NIS SEKOLAH
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Terhubung identitas siswa resmi</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        PRAKTIS
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Langsung siap melayani transaksi</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-orange-400 uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        AMAN
                    </div>
                    <p class="mt-1 text-xs text-slate-300">Sandi dapat diubah di profil siswa</p>
                </div>
            </div>
        </div>

        <!-- Right Register Form Panel -->
        <div class="flex items-center justify-center p-8 sm:p-12 lg:p-16 bg-white">
            <div class="w-full max-w-md">
                <div class="flex flex-col items-center text-center mb-7">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 border border-orange-100 text-orange-500 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Registrasi Akun Siswa</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Isi data diri dan NIS sekolah Anda dengan benar</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" autocomplete="off" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap Siswa</label>
                        <input id="name"
                               name="name"
                               type="text"
                               value="{{ old('name', '') }}"
                               placeholder="Masukkan nama lengkap"
                               autocomplete="off"
                               required
                               autofocus
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                    </div>

                    <div>
                        <label for="nis" class="block text-sm font-semibold text-slate-700 mb-1.5">NIS Sekolah</label>
                        <input id="nis"
                               name="nis"
                               type="text"
                               value="{{ old('nis', '') }}"
                               placeholder="Masukkan NIS sekolah"
                               autocomplete="off"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                    </div>

                    <div>
                        <label for="reg-password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Sandi</label>
                        <div class="relative">
                            <input id="reg-password"
                                   name="password"
                                   type="password"
                                   value=""
                                   placeholder="Minimal 6 karakter"
                                   autocomplete="new-password"
                                   required
                                   class="w-full px-4 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                            <button type="button"
                                    onclick="toggleRegisterPassword('reg-password')"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                    aria-label="Lihat sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="reg-password-confirm" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Kode Sandi</label>
                        <div class="relative">
                            <input id="reg-password-confirm"
                                   name="password_confirmation"
                                   type="password"
                                   value=""
                                   placeholder="Ulangi kode sandi"
                                   autocomplete="new-password"
                                   required
                                   class="w-full px-4 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition">
                            <button type="button"
                                    onclick="toggleRegisterPassword('reg-password-confirm')"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                    aria-label="Lihat konfirmasi sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-[0.99] text-white font-semibold text-sm shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition cursor-pointer mt-2">
                        <span>Daftar Akun Kasir</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-orange-500 hover:text-orange-600">
                        Masuk di sini
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleRegisterPassword(id) {
            const input = document.getElementById(id);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
