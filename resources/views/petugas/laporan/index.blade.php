@extends('layouts.apppetugas')

@section('title', 'Laporan Operasional KUA')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="laporan-header shadow-sm mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="laporan-header-title">
                <i class="bi bi-bar-chart-fill me-2"></i> Laporan Rekapitulasi Operasional KUA
            </div>
            <div class="laporan-header-subtitle">
                Pusat rekapitulasi data keseluruhan, harian, bulanan, dan tahunan sistem KUA Karang Baru.
            </div>
        </div>
    </div>

    {{-- FILTER & PENGATURAN CETAK DOKUMEN RESMI --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            
            {{-- FORM 1: FILTER TAMPILAN DATA --}}
            <form action="{{ route('petugas.laporan.index') }}" method="GET" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-dark">Tipe Periode Filter</label>
                        <select name="tipe_filter" id="tipe_filter" class="form-select" onchange="toggleFilterInputs()">
                            <option value="harian" {{ $tipeFilter === 'harian' ? 'selected' : '' }}>Harian (Berdasarkan Tanggal)</option>
                            <option value="bulanan" {{ $tipeFilter === 'bulanan' ? 'selected' : '' }}>Bulanan (Bulan & Tahun)</option>
                            <option value="tahunan" {{ $tipeFilter === 'tahunan' ? 'selected' : '' }}>Tahunan (Berdasarkan Tahun)</option>
                        </select>
                    </div>

                    {{-- INPUT HARIAN --}}
                    <div class="col-md-3 filter-input-group" id="group-harian" style="{{ $tipeFilter !== 'harian' ? 'display:none;' : '' }}">
                        <label class="form-label fw-semibold text-dark">Pilih Tanggal</label>
                        <input type="date" name="tanggal" id="input_tanggal" class="form-control" value="{{ $tanggal }}">
                    </div>

                    {{-- INPUT BULANAN --}}
                    <div class="col-md-2 filter-input-group" id="group-bulan" style="{{ $tipeFilter !== 'bulanan' ? 'display:none;' : '' }}">
                        <label class="form-label fw-semibold text-dark">Bulan</label>
                        <select name="bulan" id="input_bulan" class="form-select">
                            @for($i=1; $i<=12; $i++)
                                <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('\%02d',$i) ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- INPUT TAHUNAN --}}
                    <div class="col-md-2 filter-input-group" id="group-tahun" style="{{ $tipeFilter === 'harian' ? 'display:none;' : '' }}">
                        <label class="form-label fw-semibold text-dark">Tahun</label>
                        <select name="tahun" id="input_tahun" class="form-select">
                            @for($y = date('Y'); $y >= 2024; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-navy w-100">
                            <i class="bi bi-filter me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>

            {{-- FORM 2: CETAK RESMI (TERPISAH DARI FORM FILTER AGAR BERFUNGSI) --}}
            <form action="{{ route('petugas.laporan.cetak') }}" method="GET" target="_blank" id="cetakForm">
                <input type="hidden" name="tipe_filter" id="print_tipe_filter" value="{{ $tipeFilter }}">
                <input type="hidden" name="tanggal" id="print_tanggal" value="{{ $tanggal }}">
                <input type="hidden" name="bulan" id="print_bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" id="print_tahun" value="{{ $tahun }}">

                <div class="row mt-4 pt-3 border-top g-2 align-items-center">
                    <div class="col-12 mb-2">
                        <span class="fw-bold text-dark small"><i class="bi bi-printer me-1"></i> Pilih Bagian untuk Dicetak ke Dokumen Resmi:</span>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="filter[]" value="permohonan" id="c_perm" checked>
                            <label class="form-check-label small" for="c_perm">Ringkasan Pengajuan</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="filter[]" value="statistik" id="c_stat" checked>
                            <label class="form-check-label small" for="c_stat">Statistik Sistem Keseluruhan</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="filter[]" value="tabel_permohonan" id="c_tabel" checked>
                            <label class="form-check-label small" for="c_tabel">Tabel Rincian Permohonan Warga</label>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="submit" class="btn btn-success fw-bold shadow-sm w-100 py-2 px-3" style="font-size: 13px;">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Resmi
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    {{-- KARTU STATISTIK KESELURUHAN DATA DATABASE --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Pengajuan Layanan</small>
                <h3 class="fw-bold mb-0 text-dark">{{ $jumlahPengajuan }}</h3>
                <small class="text-success mt-1" style="font-size: 10px;"><i class="bi bi-check-circle me-1"></i> Disetujui: {{ $jumlahDisetujui }}</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Pengajuan Pending</small>
                <h3 class="fw-bold mb-0 text-warning">{{ $jumlahPending }}</h3>
                <small class="text-danger mt-1" style="font-size: 10px;"><i class="bi bi-x-circle me-1"></i> Ditolak: {{ $jumlahDitolak }}</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Masyarakat Terdaftar</small>
                <h3 class="fw-bold mb-0 text-success">{{ $jumlahMasyarakat }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Akun masyarakat aktif</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Berita Dipublikasi</small>
                <h3 class="fw-bold mb-0 text-info">{{ $jumlahBerita }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Artikel berita KUA</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-secondary border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Layanan KUA</small>
                <h3 class="fw-bold mb-0 text-dark">{{ $jumlahLayanan }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Jenis layanan aktif</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-danger border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Saran & Pertanyaan</small>
                <h3 class="fw-bold mb-0 text-danger">{{ $jumlahSaran }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Aspirasi masyarakat</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Komentar Berita Masuk</small>
                <h3 class="fw-bold mb-0 text-primary">{{ $jumlahKomentar }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Diskusi artikel</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-dark border-4">
                <small class="text-muted fw-semibold" style="font-size: 11px;">Total Dokumen Persyaratan</small>
                <h3 class="fw-bold mb-0 text-dark">{{ $jumlahPersyaratan }}</h3>
                <small class="text-muted mt-1" style="font-size: 10px;">Syarat berkas layanan</small>
            </div>
        </div>
    </div>

    {{-- TABEL RINCIAN PERMOHONAN LAYANAN --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-dark mb-0 fs-6">
                <i class="bi bi-file-earmark-text text-primary me-2"></i> Rincian Permohonan Layanan Masyarakat
            </h5>
            <span class="badge bg-light text-primary border px-3 py-2">Total Periode: {{ $dataPermohonan->count() }} Data</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 12px;">
                    <thead class="table-navy text-white">
                        <tr>
                            <th class="py-3 ps-4" width="60">No</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Masyarakat</th>
                            <th class="py-3">Jenis Layanan</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataPermohonan as $index =>$item)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $index + 1 }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->masyarakat->nama ?? '-' }}</div>
                                    <small class="text-muted" style="font-size: 10px;">{{ $item->masyarakat->email ?? '-' }}</small>
                                </td>
                                <td><span class="fw-semibold text-primary">{{ $item->layanan->judul ?? 'Layanan Umum' }}</span></td>
                                <td>
                                    @if($item->status === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($item->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                    Tidak ada data permohonan untuk periode filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    function toggleFilterInputs() {
        let tipe = document.getElementById('tipe_filter').value;
        let groupHarian = document.getElementById('group-harian');
        let groupBulan = document.getElementById('group-bulan');
        let groupTahun = document.getElementById('group-tahun');

        groupHarian.style.display = 'none';
        groupBulan.style.display = 'none';
        groupTahun.style.display = 'none';

        if (tipe === 'harian') {
            groupHarian.style.display = 'block';
        } else if (tipe === 'bulanan') {
            groupBulan.style.display = 'block';
            groupTahun.style.display = 'block';
        } else if (tipe === 'tahunan') {
            groupTahun.style.display = 'block';
        }

        document.getElementById('print_tipe_filter').value = tipe;
    }

    document.getElementById('input_tanggal').addEventListener('change', function() {
        document.getElementById('print_tanggal').value = this.value;
    });
    document.getElementById('input_bulan').addEventListener('change', function() {
        document.getElementById('print_bulan').value = this.value;
    });
    document.getElementById('input_tahun').addEventListener('change', function() {
        document.getElementById('print_tahun').value = this.value;
    });
</script>

<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
    }

    .laporan-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
    }

    .laporan-header-title { font-size: 22px; font-weight: 700; }
    .laporan-header-subtitle { font-size: 13px; opacity: .88; margin-top: 4px; }

    .table-navy { background-color: var(--navy-dark) !important; }
    .table-navy th { background-color: var(--navy-dark) !important; color: #fff !important; border-color: #334155 !important; }

    .btn-navy {
        background-color: var(--navy-primary);
        color: #fff;
        border: none;
    }
    .btn-navy:hover { background-color: var(--navy-dark); color: #fff; }
</style>
@endsection