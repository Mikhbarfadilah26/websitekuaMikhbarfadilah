<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Permohonan; // Sesuaikan dengan nama Model pengajuan Anda
use Illuminate\Http\Request;

class ControllerPermohonanPetugas
{
    /**
     * Menampilkan daftar permohonan masyarakat.
     */
    public function index(Request $request)
    {
        $query = Permohonan::with([
            'masyarakat',
            'layanan.persyaratan'
        ]);

        // Pencarian berdasarkan nama, email, atau nomor permohonan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', '%' . $search . '%')
                    ->orWhereHas('masyarakat', function ($subQuery) use ($search) {
                        $subQuery->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $daftarPermohonan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'petugas.permohonan.index',
            compact('daftarPermohonan')
        );
    }

    /**
     * Memperbarui status permohonan.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:diajukan,diproses,ditolak,selesai'
            ],
            'catatan_admin' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ], [
            'status.required' => 'Status permohonan wajib dipilih.',
            'status.in' => 'Status permohonan tidak valid.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $permohonan = Permohonan::findOrFail($id);

        $permohonan->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return redirect()
            ->route('petugas.permohonan.index')
            ->with('success', 'Status permohonan berhasil diperbarui.');
    }

    /**
     * Menghapus data permohonan.
     */
    public function destroy($id)
    {
        $permohonan = Permohonan::findOrFail($id);

        $permohonan->delete();

        return redirect()
            ->route('petugas.permohonan.index')
            ->with('success', 'Data permohonan berhasil dihapus.');
    }
}
