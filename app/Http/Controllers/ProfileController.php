<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the logged-in student or admin profile page.
     */
    public function index(Request $request): View
    {
        return view('profile.index', [
            'user' => $request->user(),
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Update the user's display name.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        $user = $request->user();
        if ($user instanceof User) {
            $user->update(['name' => trim($validated['name'])]);
        }

        return redirect()->route('profil.index')->with('success', 'Data profil berhasil diperbarui.');
    }

    /**
     * Allow the student (or user) to change their own password securely.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Kode sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kode sandi saat ini tidak sesuai.',
            'password.required' => 'Kode sandi baru wajib diisi.',
            'password.min' => 'Kode sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kode sandi baru tidak cocok.',
        ]);

        $user = $request->user();
        if ($user instanceof User) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('profil.index')->with('success', 'Kode sandi Anda berhasil diubah.');
    }
}
