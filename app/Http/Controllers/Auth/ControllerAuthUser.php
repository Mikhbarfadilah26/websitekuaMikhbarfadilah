<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerAuthUser
{
    /**
     * =========================================================
     * HALAMAN LOGIN INTERNAL (ADMIN & PETUGAS)
     * =========================================================
     */
    public function index()
    {
        return view('auth.loginuser');
    }

    /**
     * =========================================================
     * PROSES LOGIN ADMIN & PETUGAS
     * =========================================================
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        // Cek kredensial ke tabel users (guard web)
        if (!Auth::guard('web')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        // Regenerasi session demi keamanan
        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        // Pastikan status akun aktif / disetujui
        if (strtolower(trim($user->status)) !== 'disetujui') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun internal Anda sedang tidak aktif.',
                ])
                ->onlyInput('email');
        }

        /*
        |--------------------------------------------------------------------------
        | PENGALIHAN BERDASARKAN ROLE (ADMIN / PETUGAS)
        |--------------------------------------------------------------------------
        */

        // 1. Jika yang login adalah ADMIN
        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Selamat datang, ' . $user->nama . '!');
        }

        // 2. Jika yang login adalah PETUGAS
        if ($user->role === 'petugas') {
            return redirect()
                ->route('petugas.dashboard')
                ->with('success', 'Selamat datang di Panel Petugas, ' . $user->nama . '!');
        }

        /*
        |--------------------------------------------------------------------------
        | ROLE TIDAK DIKENALI (Misal sisa data lama di tabel users)
        |--------------------------------------------------------------------------
        */
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors([
                'email' => 'Hak akses tidak valid. Silakan login melalui portal masyarakat.',
            ])
            ->onlyInput('email');
    }

    /**
     * =========================================================
     * LOGOUT ADMIN & PETUGAS
     * =========================================================
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil keluar dari sistem.');
    }
}
