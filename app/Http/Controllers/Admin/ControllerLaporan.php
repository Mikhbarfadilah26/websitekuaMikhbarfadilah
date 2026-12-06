<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Saran;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ControllerLaporan 
{
    /**
     * Halaman utama laporan admin KUA dengan fitur filter data langsung.
     */
    public function index(Request $request)
    {
        // Ambil filter dari request (Default: kategori = semua, periode = bulan_ini)
        $kategori = $request->input('kategori', 'berita');
        $periode  = $request->input('periode', 'bulan_ini');

        // Statistik Ringkasan Atas
        $totalBerita = Berita::count();
        $beritaHariIni = Berita::whereDate('created_at', today())->count();
        $beritaBulanIni = Berita::whereYear('created_at', now()->year)
                                ->whereMonth('created_at', now()->month)
                                ->count();

        $totalLayanan = Layanan::count();
        $totalSaran = Saran::whereNull('berita_id')->count();
        $totalKomentar = Saran::whereNotNull('berita_id')->count();
        
        $totalPengajuan = class_exists(Permohonan::class) ? Permohonan::count() : 0;
        $pengajuanPending = class_exists(Permohonan::class) ? Permohonan::where('status', 'pending')->count() : 0;
        $pengajuanSelesai = class_exists(Permohonan::class) ? Permohonan::whereIn('status', ['disetujui', 'selesai'])->count() : 0;

        // Query Data Detail Berdasarkan Filter Periode & Kategori
        $dataDetail = collect();
        $query = $this->resolveQuery($kategori);

        if ($query) {
            $query = $this->applyPeriodeFilter($query, $periode);
            $dataDetail = $query->latest()->get();
        }

        return view('admin.laporan.index', compact(
            'totalBerita',
            'beritaHariIni',
            'beritaBulanIni',
            'totalLayanan',
            'totalSaran',
            'totalKomentar',
            'totalPengajuan',
            'pengajuanPending',
            'pengajuanSelesai',
            'dataDetail',
            'kategori',
            'periode'
        ));
    }

    /**
     * Helper untuk menentukan model berdasarkan kategori
     */
    private function resolveQuery($kategori)
    {
        switch ($kategori) {
            case 'berita':
                return Berita::query();
            case 'layanan':
                return Layanan::query();
            case 'pengajuan':
                return class_exists(Permohonan::class) ? Permohonan::query() : null;
            case 'saran':
                return Saran::whereNull('berita_id');
            case 'komentar':
                return Saran::whereNotNull('berita_id');
            default:
                return Berita::query();
        }
    }

    /**
     * Helper untuk filter berdasarkan waktu (Harian, Mingguan, Bulanan, Tahunan, Semua)
     */
    private function applyPeriodeFilter($query, $periode)
    {
        switch ($periode) {
            case 'hari_ini':
                return $query->whereDate('created_at', today());
            case 'minggu_ini':
                return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            case 'bulan_ini':
                return $query->whereYear('created_at', now()->year)
                             ->whereMonth('created_at', now()->month);
            case 'tahun_ini':
                return $query->whereYear('created_at', now()->year);
            case 'semua':
            default:
                return $query;
        }
    }

    /**
     * Halaman Khusus Cetak Laporan Resmi (Formal Surat)
     */
    public function cetak(Request $request)
    {
        $filter = $request->input('filter', []); 

        $data = [
            'totalBerita' => Berita::count(),
            'beritaBulanIni' => Berita::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(),
            'totalLayanan' => Layanan::count(),
            'totalSaran' => Saran::whereNull('berita_id')->count(),
            'totalKomentar' => Saran::whereNotNull('berita_id')->count(),
            'totalPengajuan' => class_exists(Permohonan::class) ? Permohonan::count() : 0,
            'pengajuanPending' => class_exists(Permohonan::class) ? Permohonan::where('status', 'pending')->count() : 0,
            'pengajuanSelesai' => class_exists(Permohonan::class) ? Permohonan::whereIn('status', ['disetujui', 'selesai'])->count() : 0,
            'filter' => empty($filter) ? ['berita', 'layanan', 'pengajuan', 'saran'] : $filter,
            'tanggalCetak' => now()->translatedFormat('d F Y'),
        ];

        return view('admin.laporan.print', $data);
    }
}