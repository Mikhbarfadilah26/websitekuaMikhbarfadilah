<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ControllerLayananPetugas 
{
    public function index(Request $request)
    {
        $query = Layanan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('isi', 'like', '%' . $search . '%');
        }

        $layanan = $query->latest()->paginate(10)->withQueryString();

        return view('petugas.layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('petugas.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required|string',
            'icon'   => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'slug'  => Str::slug($request->judul) . '-' . Str::random(5),
            'isi'   => $request->isi,
        ];

        if ($request->hasFile('gambar')) {
            $folder = public_path('foto/layanan');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($folder, $namaGambar);

            $data['gambar'] = 'foto/layanan/' . $namaGambar;
        }

        Layanan::create($data);

        return redirect()->route('petugas.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('petugas.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required|string',
            'icon'   => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $layanan->judul = $request->judul;
        $layanan->slug = Str::slug($request->judul);
        $layanan->isi = $request->isi;

        if ($request->hasFile('gambar')) {
            $folder = public_path('foto/layanan');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            if ($layanan->gambar && File::exists(public_path($layanan->gambar))) {
                File::delete(public_path($layanan->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($folder, $namaGambar);

            $layanan->gambar = 'foto/layanan/' . $namaGambar;
        }

        $layanan->save();

        return redirect()->route('petugas.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar && File::exists(public_path($layanan->gambar))) {
            File::delete(public_path($layanan->gambar));
        }

        $layanan->delete();

        return redirect()->route('petugas.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}