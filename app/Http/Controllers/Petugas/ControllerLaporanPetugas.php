<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\Masyarakat;
use App\Models\Saran;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\KomentarBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ControllerLaporanPetugas 
{
    public function index(Request $request)
    {
        $tipeFilter =$request->input('tipe_filter', 'harian');
        $tanggal    =$request->input('tanggal', date('Y-m-d'));
        $bulan      =$request->input('bulan', date('m'));
        $tahun      =$request->input('tahun', date('Y'));

        // Query Utama untuk Tabel Permohonan
        $queryPermohonan = Permohonan::with(['masyarakat', 'layanan']);
        
        // Query Counter Keseluruhan
        $queryMasyarakat  = Masyarakat::query();
        $querySaran       = Saran::query();$queryBerita      = Berita::query();
        $queryLayanan     = Layanan::query();$queryKomentar    = KomentarBerita::query();

        // Terapkan Filter Berdasarkan Waktu
        if ($tipeFilter === 'harian' &&$tanggal) {
            $queryPermohonan->whereDate('created_at',$tanggal);
            $queryMasyarakat->whereDate('created_at',$tanggal);
            $querySaran->whereDate('created_at',$tanggal);
            $queryBerita->whereDate('created_at',$tanggal);
            $queryLayanan->whereDate('created_at',$tanggal);
            $queryKomentar->whereDate('created_at',$tanggal);
        } elseif ($tipeFilter === 'bulanan' && $bulan &&$tahun) {
            $queryPermohonan->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryMasyarakat->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
            $querySaran->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryBerita->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
            $queryLayanan->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryKomentar->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
        } elseif ($tipeFilter === 'tahunan' &&$tahun) {
            $queryPermohonan->whereYear('created_at',$tahun);
            $queryMasyarakat->whereYear('created_at',$tahun);
            $querySaran->whereYear('created_at',$tahun);
            $queryBerita->whereYear('created_at',$tahun);
            $queryLayanan->whereYear('created_at',$tahun);
            $queryKomentar->whereYear('created_at',$tahun);
        }

        // Ambil Data Statistik
        $dataPermohonan   =$queryPermohonan->latest()->get();
        $jumlahPengajuan  =$dataPermohonan->count();
        $jumlahDisetujui  =$dataPermohonan->where('status', 'disetujui')->count();
        $jumlahPending    =$dataPermohonan->where('status', 'pending')->count();
        $jumlahDitolak    =$dataPermohonan->where('status', 'ditolak')->count();

        $jumlahMasyarakat = $queryMasyarakat->count();$jumlahSaran      = $querySaran->count();$jumlahBerita     = $queryBerita->count();$jumlahLayanan    = $queryLayanan->count();$jumlahKomentar   = $queryKomentar->count();$jumlahPersyaratan = 0;
        try {
            if (Schema::hasTable('persyaratan')) {
                $jumlahPersyaratan = DB::table('persyaratan')->count();
            }
        } catch (\Throwable $e) {}

        return view('petugas.laporan.index', compact(
            'dataPermohonan',
            'tipeFilter',
            'tanggal',
            'bulan',
            'tahun',
            'jumlahPengajuan',
            'jumlahDisetujui',
            'jumlahPending',
            'jumlahDitolak',
            'jumlahMasyarakat',
            'jumlahSaran',
            'jumlahBerita',
            'jumlahLayanan',
            'jumlahKomentar',
            'jumlahPersyaratan'
        ));
    }

    /**
     * Halaman Khusus Cetak Dokumen Resmi Laporan Petugas (Format Surat Resmi)
     */
    public function cetak(Request $request)
    {
        $tipeFilter =$request->input('tipe_filter', 'harian');
        $tanggal    =$request->input('tanggal', date('Y-m-d'));
        $bulan      =$request->input('bulan', date('m'));
        $tahun      =$request->input('tahun', date('Y'));
        $filter     =$request->input('filter', ['permohonan', 'statistik', 'tabel_permohonan']);

        $queryPermohonan = Permohonan::with(['masyarakat', 'layanan']);$queryMasyarakat  = Masyarakat::query();
        $querySaran       = Saran::query();$queryBerita      = Berita::query();
        $queryLayanan     = Layanan::query();$queryKomentar    = KomentarBerita::query();

        if ($tipeFilter === 'harian' &&$tanggal) {
            $queryPermohonan->whereDate('created_at',$tanggal);
            $queryMasyarakat->whereDate('created_at',$tanggal);
            $querySaran->whereDate('created_at',$tanggal);
            $queryBerita->whereDate('created_at',$tanggal);
            $queryLayanan->whereDate('created_at',$tanggal);
            $queryKomentar->whereDate('created_at',$tanggal);
        } elseif ($tipeFilter === 'bulanan' && $bulan &&$tahun) {
            $queryPermohonan->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryMasyarakat->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
            $querySaran->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryBerita->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
            $queryLayanan->whereMonth('created_at',$bulan)->whereYear('created_at', $tahun);$queryKomentar->whereMonth('created_at', $bulan)->whereYear('created_at',$tahun);
        } elseif ($tipeFilter === 'tahunan' &&$tahun) {
            $queryPermohonan->whereYear('created_at',$tahun);
            $queryMasyarakat->whereYear('created_at',$tahun);
            $querySaran->whereYear('created_at',$tahun);
            $queryBerita->whereYear('created_at',$tahun);
            $queryLayanan->whereYear('created_at',$tahun);
            $queryKomentar->whereYear('created_at',$tahun);
        }

        $data = [
            'dataPermohonan'   => $queryPermohonan->latest()->get(),
            'jumlahPengajuan'  => $queryPermohonan->count(),
            'jumlahDisetujui'  => $queryPermohonan->where('status', 'disetujui')->count(),
            'jumlahPending'    => $queryPermohonan->where('status', 'pending')->count(),
            'jumlahDitolak'    => $queryPermohonan->where('status', 'ditolak')->count(),
            'jumlahMasyarakat' => $queryMasyarakat->count(),
            'jumlahSaran'      => $querySaran->count(),
            'jumlahBerita'     => $queryBerita->count(),
            'jumlahLayanan'    => $queryLayanan->count(),
            'jumlahKomentar'   => $queryKomentar->count(),
            'tipeFilter'       => $tipeFilter,
            'tanggal'          => $tanggal,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'filter'           => empty($filter) ? ['permohonan', 'statistik', 'tabel_permohonan'] :$filter,
            'tanggalCetak'     => now()->translatedFormat('d F Y'),
        ];

        return view('petugas.laporan.print', $data);
    }
}