<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ControllerAdmin 
{
    public function index(Request $request)
    {
        // Query untuk admin dan petugas (yang berada di tabel users)
        $query = ModelUser::whereIn('role', ['admin', 'petugas']);

        // Filter berdasarkan pencarian nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan role (admin/petugas) jika dipilih
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $admin = $query->latest()->paginate(10)->withQueryString();

        $totalAdmin = ModelUser::where('role', 'admin')->count();
        $totalPetugas = ModelUser::where('role', 'petugas')->count();
        $totalSemua = ModelUser::whereIn('role', ['admin', 'petugas'])->count();

        return view('admin.admin.index', compact(
            'admin',
            'totalAdmin',
            'totalPetugas',
            'totalSemua'
        ));
    }

    public function create()
    {
        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,petugas',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:1000',
        ], [
            'role.required' => 'Role/Hak akses wajib dipilih.',
            'role.in'       => 'Role tidak valid.',
        ]);

        ModelUser::create([
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'], // Bisa 'admin' atau 'petugas'
            'no_hp'    => $validated['no_hp'] ?? null,
            'alamat'   => $validated['alamat'] ?? null,
            'status'   => 'disetujui', // Akun internal langsung aktif
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Akun internal berhasil ditambahkan dan langsung aktif.');
    }

    public function edit($id)
    {
        $admin = ModelUser::whereIn('role', ['admin', 'petugas'])->findOrFail($id);

        return view('admin.admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = ModelUser::whereIn('role', ['admin', 'petugas'])->findOrFail($id);

        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'role'     => 'required|in:admin,petugas',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:1000',
        ]);

        $admin->nama   = $validated['nama'];
        $admin->email  = $validated['email'];
        $admin->role   = $validated['role'];
        $admin->no_hp  = $validated['no_hp'] ?? null;
        $admin->alamat = $validated['alamat'] ?? null;
        $admin->status = 'disetujui';

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = ModelUser::whereIn('role', ['admin', 'petugas'])->findOrFail($id);

        // Mencegah admin menghapus akunnya sendiri
        if (auth()->id() == $admin->id) {
            return back()->with('error', 'Akun yang sedang Anda gunakan tidak dapat dihapus.');
        }

        // Mencegah penghapusan admin utama terakhir jika rolenya admin
        if ($admin->role === 'admin') {
            $jumlahAdmin = ModelUser::where('role', 'admin')->count();
            if ($jumlahAdmin <= 1) {
                return back()->with('error', 'Admin utama terakhir tidak boleh dihapus.');
            }
        }

        $admin->delete();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}