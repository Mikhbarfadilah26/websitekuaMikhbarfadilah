<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ControllerMasyarakat
{
    // Menampilkan daftar seluruh data masyarakat
    public function index(Request $request)
    {
        $query = User::where('role', 'masyarakat');

        // Fitur pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $masyarakats = $query->latest()->paginate(10);

        return view('petugas.masyarakat.index', compact('masyarakats'));
    }

    // Menampilkan form tambah akun masyarakat
    public function create()
    {
        return view('petugas.masyarakat.create');
    }

    // Menyimpan data masyarakat baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'masyarakat',
        ]);

        return redirect()
            ->route('petugas.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil ditambahkan.');
    }

    // Menampilkan detail data masyarakat tertentu
    public function show($id)
    {
        $masyarakat = User::where('role', 'masyarakat')->findOrFail($id);

        return view('petugas.masyarakat.show', compact('masyarakat'));
    }

    // Menampilkan form edit data masyarakat
    public function edit($id)
    {
        $masyarakat = User::where('role', 'masyarakat')->findOrFail($id);

        return view('petugas.masyarakat.edit', compact('masyarakat'));
    }

    // Memperbarui data masyarakat di database
    public function update(Request $request, $id)
    {
        $masyarakat = User::where('role', 'masyarakat')->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $masyarakat->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $masyarakat->name  = $request->name;
        $masyarakat->email = $request->email;

        // Password hanya diubah jika kolom password diisi
        if ($request->filled('password')) {
            $masyarakat->password = Hash::make($request->password);
        }

        $masyarakat->save();

        return redirect()
            ->route('petugas.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui.');
    }

    // Menghapus data masyarakat
    public function destroy($id)
    {
        $masyarakat = User::where('role', 'masyarakat')->findOrFail($id);
        $masyarakat->delete();

        return redirect()
            ->route('petugas.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil dihapus.');
    }
}
