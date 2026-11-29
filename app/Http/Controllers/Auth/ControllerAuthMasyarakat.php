<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ControllerAuthMasyarakat
{
    /**
     * Menampilkan halaman login & menangkap URL redirect jika ada
     */
    public function showLoginForm(Request $request)
    {
        // Jika ada parameter ?redirect=... dari tombol komentar berita, simpan ke session
        if ($request->has('redirect')) {
            session(['url_tujuan_berita' => $request->query('redirect')]);
        } else {
            session()->forget('url_tujuan_berita');
        }

        return view('masyarakat.auth.login');
    }

    /**
     * Proses verifikasi login masyarakat
     */
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $masyarakat = Masyarakat::where('email', $request->email)->first();

        if (!$masyarakat || !Hash::check($request->password, $masyarakat->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password yang kamu masukkan salah.'])
                ->withInput($request->only('email'));
        }

        if (strtolower(trim($masyarakat->status)) !== 'disetujui') {
            return back()
                ->with('pending', 'Akun Anda belum disetujui oleh admin. Silakan tunggu hingga proses persetujuan selesai.')
                ->withInput($request->only('email'));
        }

        // Login menggunakan guard masyarakat (tanpa remember me permanen)
        Auth::guard('masyarakat')->login($masyarakat, false);
        $request->session()->regenerate();

        // 1. JIKA LOGIN BERASAL DARI TOMBOL KOMENTAR BERITA
        $tujuanRedirect = $request->input('redirect') ?: session('url_tujuan_berita');

        if ($tujuanRedirect) {
            session()->forget('url_tujuan_berita');

            // Nyalakan izin khusus agar form komentar langsung terbuka
            session(['izin_komentar_berita' => true]);

            // Redirect langsung kembali ke halaman detail berita #komentar
            return redirect($tujuanRedirect);
        }

        // 2. JIKA LOGIN BIASA DARI MENU UTAMA
        return redirect()->route('masyarakat.dashboard');
    }

    /**
     * Proses logout masyarakat
     */
    public function logout(Request $request)
    {
        Auth::guard('masyarakat')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing.beranda');
    }
}
