<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Persyaratan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class ControllerPersyaratanPetugas 
{
    public function index(Request $request)
    {
        $query = Persyaratan::with('layanan');

        // PENCARIAN PERSYARATAN
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_persyaratan', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%')
                  ->orWhereHas('layanan', function ($subQuery) use ($search) {
                      $subQuery->where('judul', 'like', '%' . $search . '%');
                  });
            });
        }

        $persyaratan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.persyaratan.index', compact('persyaratan'));
    }

    public function create()
    {
        $layanan = Layanan::orderBy('judul')->get();

        return view('petugas.persyaratan.create', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'layanan_id'       => 'required|exists:layanan,id',
            'nama_persyaratan' => 'required|string|max:255',
            'keterangan'       => 'nullable|string',
        ], [
            'layanan_id.required'       => 'Layanan wajib dipilih.',
            'layanan_id.exists'         => 'Layanan yang dipilih tidak valid.',
            'nama_persyaratan.required' => 'Nama persyaratan wajib diisi.',
        ]);

        Persyaratan::create([
            'layanan_id'       => $request->layanan_id,
            'nama_persyaratan' => $request->nama_persyaratan,
            'keterangan'       => $request->keterangan,
        ]);

        return redirect()
            ->route('petugas.persyaratan.index')
            ->with('success', 'Persyaratan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $persyaratan = Persyaratan::findOrFail($id);
        $layanan = Layanan::orderBy('judul')->get();

        return view('petugas.persyaratan.edit', compact('persyaratan', 'layanan'));
    }

    public function update(Request $request, $id)
    {
        $persyaratan = Persyaratan::findOrFail($id);

        $request->validate([
            'layanan_id'       => 'required|exists:layanan,id',
            'nama_persyaratan' => 'required|string|max:255',
            'keterangan'       => 'nullable|string',
        ], [
            'layanan_id.required'       => 'Layanan wajib dipilih.',
            'layanan_id.exists'         => 'Layanan yang dipilih tidak valid.',
            'nama_persyaratan.required' => 'Nama persyaratan wajib diisi.',
        ]);

        $persyaratan->update([
            'layanan_id'       => $request->layanan_id,
            'nama_persyaratan' => $request->nama_persyaratan,
            'keterangan'       => $request->keterangan,
        ]);

        return redirect()
            ->route('petugas.persyaratan.index')
            ->with('success', 'Persyaratan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $persyaratan = Persyaratan::findOrFail($id);
        $persyaratan->delete();

        return redirect()
            ->route('petugas.persyaratan.index')
            ->with('success', 'Persyaratan berhasil dihapus.');
    }
}