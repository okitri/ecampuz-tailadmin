<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Ganti peran aktif (menu "Ubah Peran" di dropdown profil).
 * Role yang dipilih harus benar-benar dimiliki user (`roles`);
 * pilihan disimpan di session dan berlaku sampai logout.
 * Setelah ganti peran user selalu diarahkan ke halaman app showcase
 * (`/apps`) dulu, bukan langsung ke dashboard modulnya.
 */
class RoleController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'role' => ['required', Rule::in($user->allRoles())],
        ]);

        if ($validated['role'] !== $user->activeRole()) {
            session(['active_role' => $validated['role']]);
            $request->session()->regenerateToken();
        }

        return redirect()->route('apps.index');
    }
}
