<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display store and cashier settings.
     */
    public function index(Request $request): View
    {
        return view('settings.index', [
            'settings' => Setting::allMapped(),
            'user' => $request->user(),
        ]);
    }

    /**
     * Update store and cashier settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_toko' => ['required', 'string', 'max:100'],
            'nama_sekolah' => ['required', 'string', 'max:120'],
            'pajak_persen' => ['required', 'numeric', 'min:0', 'max:50'],
            'ambang_stok_menipis' => ['required', 'integer', 'min:1', 'max:100'],
            'struk_footer' => ['nullable', 'string', 'max:255'],
            'cashier_name' => ['required', 'string', 'max:100'],
            'new_password' => ['nullable', 'string', 'min:6'],
        ]);

        Setting::setValue('nama_toko', $validated['nama_toko']);
        Setting::setValue('nama_sekolah', $validated['nama_sekolah']);
        Setting::setValue('pajak_persen', (string) $validated['pajak_persen']);
        Setting::setValue('ambang_stok_menipis', (string) $validated['ambang_stok_menipis']);
        Setting::setValue('struk_footer', $validated['struk_footer'] ?? '');

        $user = $request->user();
        if ($user instanceof User) {
            $userUpdate = ['name' => $validated['cashier_name']];
            if (! empty($validated['new_password'])) {
                $userUpdate['password'] = Hash::make($validated['new_password']);
            }
            $user->update($userUpdate);
        }

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan berhasil disimpan!');
    }
}
