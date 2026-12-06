<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ControllerPermohonan 
{
    /**
     * Menampilkan daftar permohonan aktif milik user yang sedang login.
     */
    public function index()
    {
        $permohonan = Permohonan::with('layanan.persyaratan')
            ->where('masyarakat_id', auth()->id())
            ->whereIn('status', ['diajukan', 'diproses'])
            ->latest()
            ->paginate(10);

        return view('masyarakat.permohonan.index', compact('permohonan'));
    }

    /**
     * Menampilkan form tambah permohonan.
     */
    public function create()
    {
        $layanan = Layanan::with('persyaratan')
            ->orderBy('judul')
            ->get();

        return view('masyarakat.permohonan.create', compact('layanan'));
    }

    /**
     * Menyimpan permohonan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'layanan_id' => ['required', 'exists:layanan,id'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ], [
            'layanan_id.required' => 'Silakan pilih jenis layanan.',
            'layanan_id.exists'   => 'Layanan yang dipilih tidak tersedia.',
            'keterangan.max'      => 'Keterangan maksimal 2000 karakter.',
        ]);

        // Menyimpan data permohonan
        Permohonan::create([
            'masyarakat_id'    => auth()->id(),
            'layanan_id'       => $validated['layanan_id'],
            'nomor_permohonan' => $this->generateNomorPermohonan(),
            'tanggal_pengajuan' => now()->toDateString(),
            'status'           => 'diajukan',
            'keterangan'       => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('masyarakat.permohonan.index')
            ->with(
                'success_permohonan',
                'Anda berhasil membuat permohonan! Silakan antar berkas persyaratan ke Kantor KUA dalam jangka waktu 3 hari.'
            );
    }

    /**
     * Menampilkan form edit permohonan (hanya jika status masih 'diajukan').
     */
    public function edit($id)
    {
        $permohonan = $this->findActivePermohonan($id);

        $layanan = Layanan::with('persyaratan')
            ->orderBy('judul')
            ->get();

        return view('masyarakat.permohonan.edit', compact('permohonan', 'layanan'));
    }

    /**
     * Memperbarui data permohonan.
     */
    public function update(Request $request, $id)
    {
        $permohonan = $this->findActivePermohonan($id);

        $validated = $request->validate([
            'layanan_id' => ['required', 'exists:layanan,id'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ], [
            'layanan_id.required' => 'Silakan pilih jenis layanan.',
            'layanan_id.exists'   => 'Layanan tidak tersedia.',
            'keterangan.max'      => 'Keterangan maksimal 2000 karakter.',
        ]);

        $permohonan->update([
            'layanan_id' => $validated['layanan_id'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('masyarakat.permohonan.index')
            ->with('success', 'Permohonan berhasil diperbarui.');
    }

    /**
     * Menghapus / membatalkan permohonan.
     */
    public function destroy($id)
    {
        $permohonan = $this->findActivePermohonan($id);
        $permohonan->delete();

        return redirect()
            ->route('masyarakat.permohonan.index')
            ->with('success', 'Permohonan berhasil dibatalkan.');
    }

    /**
     * Menampilkan riwayat seluruh permohonan user.
     */
    public function riwayat()
    {
        $permohonan = Permohonan::with('layanan.persyaratan')
            ->where('masyarakat_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('masyarakat.permohonan.riwayat', compact('permohonan'));
    }

    /**
     * Helper: Membuat nomor permohonan otomatis yang unik.
     */
    private function generateNomorPermohonan(): string
    {
        do {
            $nomor = 'PMH-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Permohonan::where('nomor_permohonan', $nomor)->exists());

        return $nomor;
    }

    /**
     * Helper: Mencari permohonan milik user yang statusnya masih 'diajukan'.
     */
    private function findActivePermohonan($id)
    {
        return Permohonan::where('masyarakat_id', auth()->id())
            ->where('status', 'diajukan')
            ->findOrFail($id);
    }
}