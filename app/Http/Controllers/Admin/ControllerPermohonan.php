<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use Illuminate\Http\Request;

class ControllerPermohonan
{
    public function index()
    {
        $daftarPermohonan = Permohonan::with([
            'masyarakat',
            'layanan.persyaratan'
        ])->latest()->paginate(10);

        return view('admin.permohonan.index', compact('daftarPermohonan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diajukan,diproses,ditolak,selesai',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $permohonan = Permohonan::findOrFail($id);

        $permohonan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.permohonan.index')
            ->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $permohonan = Permohonan::findOrFail($id);
        $permohonan->delete();

        return redirect()
            ->route('admin.permohonan.index')
            ->with('success', 'Permohonan berhasil dihapus.');
    }
}
