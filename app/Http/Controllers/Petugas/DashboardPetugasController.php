<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Saran;
use App\Models\Masyarakat;
use App\Models\Permohonan; // <-- Gunakan Model Permohonan
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardPetugasController 
{
    public function index()
    {
        $totalBerita = 0;
        $totalLayanan = 0;
        $totalKomentar = 0;
        $totalPertanyaan = 0;
        $totalMasyarakat = 0;
        $totalPersyaratan = 0;
        $totalPermohonan = 0; // <-- Ganti dari totalPengajuan menjadi totalPermohonan
        $totalSaranBaru = 0;

        try {
            $totalBerita = Berita::count();
        } catch (\Throwable $e) {}

        try {
            $totalLayanan = Layanan::count();
        } catch (\Throwable $e) {}

        try {
            $totalKomentar = \App\Models\KomentarBerita::whereNull('tanggapan')->count();
        } catch (\Throwable $e) {}

        try {
            $totalPertanyaan = Saran::where('status', 'baru')->count();
        } catch (\Throwable $e) {}

        try {
            $totalMasyarakat = Masyarakat::count();
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasTable('persyaratan')) {
                $totalPersyaratan = DB::table('persyaratan')->count();
            }
        } catch (\Throwable $e) {}

        try {
            if (class_exists(Permohonan::class)) {
                $totalPermohonan = Permohonan::count(); // <-- Hitung dari model Permohonan
            }
        } catch (\Throwable $e) {}

        // Informasi Akun Petugas yang sedang login
        $petugas = auth()->user();
        $namaPetugas = $petugas->nama ?? $petugas->name ?? 'Petugas KUA';
        
        $fotoPetugas = $petugas->foto && file_exists(public_path($petugas->foto))
            ? asset($petugas->foto)
            : asset('foto/landing/7.png');

        $waktu = now()->translatedFormat('l, d F Y');

        return view('petugas.dashboard', compact(
            'totalBerita',
            'totalLayanan',
            'totalKomentar',
            'totalPertanyaan',
            'totalMasyarakat',
            'totalPersyaratan',
            'totalPermohonan', // <-- Kirim ke view dengan nama totalPermohonan
            'totalSaranBaru',
            'namaPetugas',
            'fotoPetugas',
            'waktu'
        ));
    }
}