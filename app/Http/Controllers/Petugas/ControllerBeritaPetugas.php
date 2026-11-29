<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ControllerBeritaPetugas 
{
    public function index(Request $request)
    {
        $query = Berita::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('konten', 'like', '%' . $search . '%');
        }

        $berita = $query->latest()->paginate(10)->withQueryString();

        return view('petugas.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('petugas.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'slug'  => Str::slug($request->judul) . '-' . Str::random(5),
            'konten' => $request->konten,
        ];

        if ($request->hasFile('foto')) {
            $folder = public_path('foto/berita');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($folder, $namaFoto);

            $data['foto'] = 'foto/berita/' . $namaFoto;
        }

        Berita::create($data);

        return redirect()->route('petugas.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('petugas.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
        ];

        if ($request->hasFile('foto')) {
            $folder = public_path('foto/berita');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            // Hapus foto lama jika ada
            if ($berita->foto && File::exists(public_path($berita->foto))) {
                File::delete(public_path($berita->foto));
            } elseif ($berita->gambar && File::exists(public_path('foto/berita/' . $berita->gambar))) {
                File::delete(public_path('foto/berita/' . $berita->gambar));
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($folder, $namaFoto);

            $data['foto'] = 'foto/berita/' . $namaFoto;
        }

        $berita->update($data);

        return redirect()->route('petugas.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->foto && File::exists(public_path($berita->foto))) {
            File::delete(public_path($berita->foto));
        }

        $berita->delete();

        return redirect()->route('petugas.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}