<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use Illuminate\Http\Request;

class ControllerPengajuan
{
    /**
     * Menampilkan seluruh pengajuan masyarakat
     */
    public function index()
    {
        $daftarPengajuan = Permohonan::with([
            'masyarakat',
            'layanan'
        ])
            ->latest()
            ->paginate(10);

        return view('admin.pengajuan.index', compact('daftarPengajuan'));
    }

    /**
     * Memperbarui status pengajuan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak,selesai',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $pengajuan = Permohonan::findOrFail($id);

        $pengajuan->status = $request->status;
        $pengajuan->catatan_admin = $request->catatan_admin;

        $pengajuan->save();

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    /**
     * Melihat detail pengajuan
     */
    public function show($id)
    {
        $pengajuan = Permohonan::with([
            'masyarakat',
            'layanan'
        ])->findOrFail($id);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Menghapus pengajuan
     */
    public function destroy($id)
    {
        $pengajuan = Permohonan::findOrFail($id);

        $pengajuan->delete();

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }
}
