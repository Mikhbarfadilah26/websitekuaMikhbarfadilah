<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ControllerMasyarakat
{
    public function index(Request $request)
    {
        $jumlahSemua = Masyarakat::count();
        $jumlahPending = Masyarakat::where('status', 'pending')->count();
        $jumlahDisetujui = Masyarakat::where('status', 'disetujui')->count();
        $jumlahDitolak = Masyarakat::where('status', 'ditolak')->count();

        $query = Masyarakat::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $masyarakat = $query->latest()->paginate(10)->withQueryString();

        return view('admin.masyarakat.index', compact(
            'masyarakat',
            'jumlahSemua',
            'jumlahPending',
            'jumlahDisetujui',
            'jumlahDitolak'
        ));
    }

    public function create()
    {
        return view('admin.masyarakat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:masyarakat,email',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        Masyarakat::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
            'status'   => 'disetujui', // Otomatis disetujui jika ditambahkan admin
        ]);

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil ditambahkan dan otomatis disetujui.');
    }

    public function edit(Masyarakat $masyarakat)
    {
        return view('admin.masyarakat.edit', compact('masyarakat'));
    }

    public function update(Request $request, Masyarakat $masyarakat)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:masyarakat,email,' . $masyarakat->id,
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
            'status'   => 'required|in:pending,disetujui,ditolak',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'nama'   => $request->nama,
            'email'  => $request->email,
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $masyarakat->update($data);

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui.');
    }

    public function destroy(Masyarakat $masyarakat)
    {
        $masyarakat->delete();

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil dihapus.');
    }

    public function setujui(Masyarakat $masyarakat)
    {
        $masyarakat->update(['status' => 'disetujui']);

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Pendaftaran masyarakat berhasil disetujui.');
    }

    public function tolak(Masyarakat $masyarakat)
    {
        $masyarakat->update(['status' => 'ditolak']);

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Pendaftaran masyarakat berhasil ditolak.');
    }
}
