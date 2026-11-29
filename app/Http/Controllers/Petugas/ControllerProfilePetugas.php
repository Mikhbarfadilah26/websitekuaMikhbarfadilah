<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ControllerProfilePetugas 
{
    public function index()
    {
        return view('petugas.profil.index');
    }

    // Ubah nama method dari 'update' menjadi 'updateProfile' sesuai routing
    public function updateProfile(Request $request)
    {
        $petugas = auth()->user();

        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $petugas->id,
            'password' => 'nullable|min:6|confirmed',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $petugas->nama = $request->nama;
        // Jika kolom tabel database Anda menggunakan 'name' alih-alih 'nama', aktifkan baris bawah:
        // $petugas->name = $request->nama;
        
        $petugas->email = $request->email;

        if ($request->filled('password')) {
            $petugas->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $folder = public_path('foto/petugas');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            // Hapus foto lama jika ada
            if ($petugas->foto && File::exists(public_path($petugas->foto))) {
                File::delete(public_path($petugas->foto));
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($folder, $namaFoto);

            $petugas->foto = 'foto/petugas/' . $namaFoto;
        }

        $petugas->save();

        return redirect()
            ->route('petugas.profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}