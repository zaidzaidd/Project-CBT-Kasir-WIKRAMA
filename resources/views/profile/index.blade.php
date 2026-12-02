@extends('layouts.app')

@section('title', 'Profil Saya')

@section('header-left')
    <h2 class="text-lg font-extrabold text-slate-900">{{ $user?->isAdmin() ? 'Profil Admin' : 'Profil Siswa' }}</h2>
@endsection

@section('content')
    <main class="flex-1 overflow-y-auto pos-scroll p-5 lg:p-7">
        <div class="max-w-4xl mx-auto space-y-6">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $user?->isAdmin() ? 'Profil Admin' : 'Profil Siswa Kasir' }}</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola informasi akun dan ubah kode sandi pribadi Anda dengan aman.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Profile Details Card -->
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                    <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Informasi Akun</h2>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                                {{ $user?->nis ? 'NIS Sekolah' : 'Username' }}
                            </div>
                            <div class="text-sm font-extrabold text-slate-800 mt-1">
                                {{ $user?->nis ?: $user?->username }}
                            </div>
                        </div>

                        <div class="rounded-xl bg-orange-50/70 border border-orange-100 p-3.5">
                            <div class="text-[11px] font-bold uppercase tracking-wide text-orange-500">Peran</div>
                            <div class="text-sm font-extrabold text-orange-700 mt-1">
                                {{ $user?->role ?? 'Siswa' }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('profil.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="profile_name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input id="profile_name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name', $user?->name) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl border border-slate-200 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition cursor-pointer">
                            Simpan Nama Profil
                        </button>
                    </form>
                </div>

                <!-- Change Password Card -->
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                    <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Ubah Kode Sandi</h2>

                    <form action="{{ route('profil.password') }}" method="POST" autocomplete="off" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-bold text-slate-700 mb-1.5">Kode Sandi Saat Ini</label>
                            <div class="relative">
                                <input id="current_password"
                                       type="password"
                                       name="current_password"
                                       value=""
                                       placeholder="Masukkan kode sandi lama"
                                       autocomplete="current-password"
                                       required
                                       class="w-full px-4 pr-11 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                                <button type="button" onclick="toggleProfilePw('current_password')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="new_pw" class="block text-sm font-bold text-slate-700 mb-1.5">Kode Sandi Baru</label>
                            <div class="relative">
                                <input id="new_pw"
                                       type="password"
                                       name="password"
                                       value=""
                                       placeholder="Minimal 6 karakter"
                                       autocomplete="new-password"
                                       required
                                       class="w-full px-4 pr-11 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                                <button type="button" onclick="toggleProfilePw('new_pw')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="new_pw_confirm" class="block text-sm font-bold text-slate-700 mb-1.5">Konfirmasi Kode Sandi Baru</label>
                            <div class="relative">
                                <input id="new_pw_confirm"
                                       type="password"
                                       name="password_confirmation"
                                       value=""
                                       placeholder="Ulangi kode sandi baru"
                                       autocomplete="new-password"
                                       required
                                       class="w-full px-4 pr-11 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                                <button type="button" onclick="toggleProfilePw('new_pw_confirm')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                            Ubah Kode Sandi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script>
    function toggleProfilePw(id) {
        const input = document.getElementById(id);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush
