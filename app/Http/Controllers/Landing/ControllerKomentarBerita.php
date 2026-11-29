<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\KomentarBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerKomentarBerita 
{
    public function store(Request $request, $slug)
    {
        $request->validate([
            'isi_komentar' => 'required|string|max:2000',
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        $masyarakat = Auth::guard('masyarakat')->user();

        if (!$masyarakat || strtolower(trim($masyarakat->status)) !== 'disetujui') {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengirim komentar.');
        }

        $berita = Berita::where('slug', $slug)->firstOrFail();

        KomentarBerita::create([
            'berita_id'     => $berita->id,
            'masyarakat_id' => $masyarakat->id, // <--- Diubah dari user_id menjadi masyarakat_id
            'isi_komentar'  => $request->isi_komentar,
        ]);

        // Hapus izin komentar & logout sesi setelah selesai berkomentar agar berikutnya wajib login lagi
        session()->forget('izin_komentar_berita');
        Auth::guard('masyarakat')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('berita.detail', $berita->slug) . '#komentar')
            ->with('success', 'Komentar Anda berhasil dikirim.');
    }
}