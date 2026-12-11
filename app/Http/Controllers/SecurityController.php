<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SecurityController extends Controller
{
    /**
     * Menampilkan dashboard pengguna terautentikasi.
     */
    public function dashboard(Request $request): View
    {
        return view('security.dashboard', [
            'user' => $request->user(),
            'totalMahasiswa' => Mahasiswa::count(),
        ]);
    }

    /**
     * Menampilkan halaman panel admin khusus role Administrator.
     */
    public function adminPanel(): View
    {
        Gate::authorize('access-admin');

        return view('security.admin', [
            'users' => User::orderBy('id', 'asc')->get(),
            'roles' => UserRole::cases(),
            'totalMahasiswa' => Mahasiswa::count(),
        ]);
    }

    /**
     * Memperbarui role pengguna dari panel admin.
     */
    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('access-admin');

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ], [
            'role.required' => 'Role wajib dipilih.',
        ]);

        if ($request->user()->is($user) && $validated['role'] !== UserRole::Admin->value) {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $user->update([
            'role' => UserRole::from($validated['role']),
        ]);

        return back()->with('success', "Role untuk {$user->name} berhasil diperbarui menjadi {$user->role->label()}.");
    }

    /**
     * Menampilkan Pusat Keamanan untuk demonstrasi Validasi Input, XSS, CSRF, SQLi, dan RBAC.
     */
    public function securityLab(): View
    {
        return view('security.lab');
    }

    /**
     * Memproses form uji XSS & CSRF dengan validasi ketat serta sanitasi output aman.
     */
    public function testXssAndCsrf(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'min:2', 'max:60'],
            'pesan' => ['required', 'string', 'min:3', 'max:300'],
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'nama_pengirim.min' => 'Nama pengirim minimal 2 karakter.',
            'nama_pengirim.max' => 'Nama pengirim maksimal 60 karakter.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan minimal 3 karakter.',
            'pesan.max' => 'Pesan maksimal 300 karakter.',
        ]);

        return redirect()->route('security.lab')->with('xss_result', [
            'nama_pengirim' => $validated['nama_pengirim'],
            'raw_input' => $validated['pesan'],
            'stripped_input' => strip_tags($validated['pesan']),
        ]);
    }
}
