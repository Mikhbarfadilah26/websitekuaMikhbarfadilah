<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Permohonan; // Sesuaikan dengan nama Model pengajuan Anda
use Illuminate\Http\Request;

class ControllerPengajuanPetugas 
{
    public function index(Request $request)
    {
        $query = Permohonan::with('user');

        // Fitur pencarian sederhana jika diperlukan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $daftarPengajuan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pengajuan.index', compact('daftarPengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'        => 'required|in:pending,disetujui,ditolak,selesai',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $pengajuan = Permohonan::findOrFail($id);
        $pengajuan->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengajuan = Permohonan::findOrFail($id);
        $pengajuan->delete();

        return back()->with('success', 'Data pengajuan berhasil dihapus.');
    }
}