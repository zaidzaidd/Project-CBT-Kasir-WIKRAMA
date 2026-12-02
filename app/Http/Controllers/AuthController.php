<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the student cashier login page (using school NIS) with empty fields.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterAuth(Auth::user());
        }

        return view('auth.login', [
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Authenticate a student cashier using school NIS and password.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'NIS sekolah wajib diisi.',
            'password.required' => 'Kode sandi wajib diisi.',
        ]);

        $identifier = trim($credentials['username']);
        $remember = $request->boolean('remember');

        if (Auth::attempt(['nis' => $identifier, 'password' => $credentials['password']], $remember)) {
            $user = Auth::user();
            if ($user instanceof User && $user->isAdmin()) {
                Auth::logout();

                return back()
                    ->withErrors(['username' => 'Akun Admin tidak login di sini. Silakan gunakan tab Login Admin.'])
                    ->onlyInput('username');
            }

            $request->session()->regenerate();

            return $this->redirectAfterAuth($user);
        }

        return back()
            ->withErrors(['username' => 'NIS sekolah atau kode sandi yang Anda masukkan salah.'])
            ->onlyInput('username');
    }

    /**
     * Show the dedicated Admin-only login page (username & password, without NIS).
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterAuth(Auth::user());
        }

        return view('auth.admin-login', [
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Authenticate an Admin account exclusively (without NIS).
     */
    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username admin wajib diisi.',
            'password.required' => 'Kode sandi wajib diisi.',
        ]);

        $identifier = trim($credentials['username']);
        $remember = $request->boolean('remember');

        $authenticated = false;
        foreach (['username', 'email'] as $field) {
            if (Auth::attempt([$field => $identifier, 'password' => $credentials['password']], $remember)) {
                $authenticated = true;
                break;
            }
        }

        if ($authenticated) {
            $user = Auth::user();
            if (! ($user instanceof User && $user->isAdmin())) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['username' => 'Akses ditolak. Halaman ini khusus untuk akun Admin saja.'])
                    ->onlyInput('username');
            }

            $request->session()->regenerate();

            return $this->redirectAfterAuth($user);
        }

        return back()
            ->withErrors(['username' => 'Username admin atau kode sandi yang Anda masukkan salah.'])
            ->onlyInput('username');
    }

    /**
     * Show the empty student registration form.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterAuth(Auth::user());
        }

        return view('auth.register', [
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Register a new student cashier account using school NIS and password.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nis' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:users,nis', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap siswa wajib diisi.',
            'nis.required' => 'NIS sekolah wajib diisi.',
            'nis.regex' => 'NIS sekolah hanya boleh berisi huruf, angka, atau tanda hubung.',
            'nis.unique' => 'NIS sekolah tersebut sudah terdaftar.',
            'password.required' => 'Kode sandi wajib diisi.',
            'password.min' => 'Kode sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kode sandi tidak cocok.',
        ]);

        $student = User::query()->create([
            'name' => trim($validated['name']),
            'nis' => trim($validated['nis']),
            'username' => trim($validated['nis']),
            'email' => null,
            'role' => 'Siswa',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($student);
        $request->session()->regenerate();

        return redirect()->route('kasir.index')->with('success', 'Pendaftaran akun siswa berhasil! Selamat bertugas sebagai kasir.');
    }

    /**
     * Log the current user out.
     */
    public function logout(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();
        $wasAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route($wasAdmin ? 'admin.login' : 'login')
            ->with('success', 'Anda telah keluar dari aplikasi.');
    }

    /**
     * Redirect user to their role-appropriate landing screen.
     */
    private function redirectAfterAuth(mixed $user): RedirectResponse
    {
        if ($user instanceof User && $user->isAdmin()) {
            return redirect()->intended(route('products.index'));
        }

        return redirect()->intended(route('kasir.index'));
    }
}
