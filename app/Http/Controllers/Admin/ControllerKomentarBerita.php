<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KomentarBerita;
use Illuminate\Http\Request;
class ControllerKomentarBerita
{
    public function index(Request $request)
    {
        $query = KomentarBerita::with(['berita', 'masyarakat']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('isi_komentar', 'like', "%{$search}%")
                    ->orWhere('tanggapan', 'like', "%{$search}%")
                    ->orWhereHas('berita', function ($qb) use ($search) {
                        $qb->where('judul', 'like', "%{$search}%");
                    })
                    ->orWhereHas('masyarakat', function ($qm) use ($search) {
                        $qm->where('nama', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->status === 'belum') {
            $query->whereNull('tanggapan');
        } elseif ($request->status === 'sudah') {
            $query->whereNotNull('tanggapan');
        }

        $komentar = $query
            ->orderByRaw('tanggapan IS NOT NULL')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.komentar.index', compact('komentar'));
    }

    public function balas(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string|max:2000',
        ], [
            'tanggapan.required' => 'Tanggapan tidak boleh kosong.',
            'tanggapan.max' => 'Tanggapan maksimal 2000 karakter.',
        ]);

        $komentar = KomentarBerita::findOrFail($id);

        $komentar->update([
            'tanggapan' => $request->tanggapan,
            'dibalas_oleh' => 'admin',
        ]);

        return redirect()
            ->route('admin.komentar.index')
            ->with('success', 'Tanggapan Admin berhasil dikirim.');
    }

    public function destroy($id)
    {
        KomentarBerita::findOrFail($id)->delete();

        return redirect()
            ->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}