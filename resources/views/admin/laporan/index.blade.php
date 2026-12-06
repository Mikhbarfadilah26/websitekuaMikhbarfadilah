@extends('layouts.appadmin')

@section('title', 'Laporan & Statistik | KUA Karang Baru')
@section('page-title', 'Laporan KUA')
@section('breadcrumb', 'Laporan')

@section('content')

@php
    $namaBulan = now()->translatedFormat('F Y');
    $tanggalHariIni = now()->translatedFormat('d F Y');
@endphp

<div class="container-fluid halaman-laporan py-2">

    {{-- =====================================================
         HEADER UI DASHBOARD
    ====================================================== --}}
    <div class="laporan-header mb-4">
        <div class="laporan-header-content">
            <span class="laporan-eyebrow">
                <i class="bi bi-moon-stars-fill me-1"></i> PUSAT INFORMASI ADMINISTRATOR KUA
            </span>

            <h3 class="laporan-title">
                <i class="bi bi-file-earmark-medical-fill"></i>
                Laporan & Statistik Layanan
            </h3>

            <p class="laporan-subtitle">
                Pantau rekapitulasi data secara langsung berdasarkan kategori dan rentang waktu tanpa harus berpindah halaman.
            </p>

            <div class="d-flex align-items-center gap-3 flex-wrap mt-3">
                <div class="laporan-date mb-0">
                    <i class="bi bi-calendar3 me-1"></i> {{ $tanggalHariIni }}
                </div>
            </div>
        </div>

        <div class="laporan-header-icon">
            <i class="bi bi-journal-richtext"></i>
        </div>

        <div class="header-circle circle-one"></div>
        <div class="header-circle circle-two"></div>
    </div>


    {{-- =====================================================
         SECTION 1: PRATINJAU & TABEL DATA INTERAKTIF (BARU)
    ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <h5 class="fw-bold text-success mb-1">
                    <i class="bi bi-table me-2"></i> Pratinjau & Lihat Data Rinci Langsung
                </h5>
                <p class="text-muted small mb-0">Pilih kategori dan rentang waktu untuk melihat tabel data secara instan di bawah.</p>
            </div>
        </div>

        <!-- Form Filter Interaktif Langsung Tampil Data -->
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end mb-4 bg-light p-3 rounded-3 border">
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted">Pilih Kategori Data</label>
                <select name="kategori" class="form-select select2-custom">
                    <option value="berita" {{ $kategori == 'berita' ? 'selected' : '' }}>Statistik Berita & Syiar</option>
                    <option value="layanan" {{ $kategori == 'layanan' ? 'selected' : '' }}>Data Jenis Layanan KUA</option>
                    <option value="pengajuan" {{ $kategori == 'pengajuan' ? 'selected' : '' }}>Pengajuan Permohonan Warga</option>
                    <option value="saran" {{ $kategori == 'saran' ? 'selected' : '' }}>Saran & Konsultasi Masyarakat</option>
                    <option value="komentar" {{ $kategori == 'komentar' ? 'selected' : '' }}>Komentar Berita</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted">Pilih Periode Waktu</label>
                <select name="periode" class="form-select select2-custom">
                    <option value="hari_ini" {{ $periode == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu_ini" {{ $periode == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan_ini" {{ $periode == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahun_ini" {{ $periode == 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                    <option value="semua" {{ $periode == 'semua' ? 'selected' : '' }}>Semua Waktu (Keseluruhan)</option>
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-search"></i> Tampilkan Data
                </button>
            </div>
        </form>

        <!-- Tabel Hasil Data Interaktif -->
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-success text-dark">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        @if($kategori == 'berita')
                            <th>Judul Berita</th>
                            <th>Penulis</th>
                            <th>Tanggal Dibuat</th>
                        @elseif($kategori == 'layanan')
                            <th>Nama Layanan</th>
                            <th>Deskripsi Singkat</th>
                            <th>Tanggal Ditambahkan</th>
                        @elseif($kategori == 'pengajuan')
                            <th>Nama Pemohon / Layanan</th>
                            <th>Status Pengajuan</th>
                            <th>Tanggal Pengajuan</th>
                        @elseif($kategori == 'saran' || $kategori == 'komentar')
                            <th>Nama Pengirim</th>
                            <th>Isi Pesan / Komentar</th>
                            <th>Tanggal</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataDetail as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            @if($kategori == 'berita')
                                <td class="fw-bold">{{ $item->judul ?? '-' }}</td>
                                <td>{{ $item->user->name ?? 'Admin' }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>
                            @elseif($kategori == 'layanan')
                                <td class="fw-bold">{{ $item->nama_layanan ?? $item->nama ?? '-' }}</td>
                                <td>{{ Str::limit($item->deskripsi ?? '-', 60) }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                            @elseif($kategori == 'pengajuan')
                                <td class="fw-bold">{{ $item->nama_lengkap ?? $item->nama ?? 'Warga' }} <br><small class="text-muted">{{ $item->layanan->nama_layanan ?? '' }}</small></td>
                                <td>
                                    <span class="badge bg-{{ $item->status == 'pending' ? 'warning' : 'success' }}">
                                        {{ ucfirst($item->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>
                            @elseif($kategori == 'saran' || $kategori == 'komentar')
                                <td class="fw-bold">{{ $item->nama ?? 'Anonim' }}</td>
                                <td>{{ Str::limit($item->pesan ?? $item->komentar ?? '-', 80) }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada data yang ditemukan untuk periode dan kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- =====================================================
         SECTION 2: PENGATURAN CETAK DOKUMEN RESMI (PDF)
    ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-4 bg-white">
        <form action="{{ route('admin.laporan.cetak') }}" method="GET" target="_blank">
            <h5 class="fw-bold text-success mb-3">
                <i class="bi bi-printer-fill me-2"></i> Cetak Dokumen Rekapitulasi Resmi (Arsip Fisik)
            </h5>
            <p class="text-muted small mb-3">Pilih komponen data yang ingin disertakan di dalam lembar cetak fisik kantor:</p>
            
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="form-check custom-checkbox">
                        <input class="form-check-input" type="checkbox" name="filter[]" value="berita" id="f_berita" checked>
                        <label class="form-check-label fw-bold" for="f_berita">Statistik Berita & Syiar</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check custom-checkbox">
                        <input class="form-check-input" type="checkbox" name="filter[]" value="layanan" id="f_layanan" checked>
                        <label class="form-check-label fw-bold" for="f_layanan">Data Jenis Layanan KUA</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check custom-checkbox">
                        <input class="form-check-input" type="checkbox" name="filter[]" value="pengajuan" id="f_pengajuan" checked>
                        <label class="form-check-label fw-bold" for="f_pengajuan">Pengajuan Permohonan Warga</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check custom-checkbox">
                        <input class="form-check-input" type="checkbox" name="filter[]" value="saran" id="f_saran" checked>
                        <label class="form-check-label fw-bold" for="f_saran">Saran, Tanya & Komentar</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-outline-success px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf-fill"></i> Buka Pratinjau & Cetak Dokumen Resmi
            </button>
        </form>
    </div>


    {{-- =====================================================
         RINGKASAN STATISTIK KESELURUHAN (KARTU ATAS)
    ====================================================== --}}
    <div class="section-heading mb-3">
        <div>
            <span class="section-eyebrow">PUBLIKASI & SYIAR INFORMASI</span>
            <h5>Statistik Berita & Informasi</h5>
            <p>Rekapitulasi warta dan kegiatan keagamaan secara umum.</p>
        </div>
        <div class="section-icon">
            <i class="bi bi-newspaper"></i>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="statistik-card">
                <div class="statistik-top">
                    <div class="statistik-icon"><i class="bi bi-newspaper"></i></div>
                    <span class="statistik-label">KESELURUHAN</span>
                </div>
                <div class="statistik-number">{{ number_format($totalBerita) }}</div>
                <div class="statistik-title">Total Berita</div>
                <p class="statistik-description">Seluruh warta dan artikel tersimpan dalam sistem.</p>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="statistik-card">
                <div class="statistik-top">
                    <div class="statistik-icon"><i class="bi bi-calendar-check-fill"></i></div>
                    <span class="statistik-label">HARI INI</span>
                </div>
                <div class="statistik-number">{{ number_format($beritaHariIni) }}</div>
                <div class="statistik-title">Berita Hari Ini</div>
                <p class="statistik-description">Berita yang diunggah pada tanggal aktif.</p>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="statistik-card">
                <div class="statistik-top">
                    <div class="statistik-icon"><i class="bi bi-calendar-month-fill"></i></div>
                    <span class="statistik-label">BULAN INI</span>
                </div>
                <div class="statistik-number">{{ number_format($beritaBulanIni) }}</div>
                <div class="statistik-title">Berita Bulan Ini</div>
                <p class="statistik-description">Total syiar warta selama periode {{ $namaBulan }}.</p>
            </div>
        </div>
    </div>

</div>

<style>
    :root {
        --laporan-dark: #204e3b;
        --laporan-green: #2e6b52;
        --laporan-medium: #5a8f76;
        --laporan-soft: #e5f1ea;
        --laporan-light: #f2f7f4;
        --laporan-border: #d2e4d8;
        --laporan-text: #2c3e35;
        --laporan-muted: #6b7c72;
    }
    .laporan-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 180px;
        padding: 32px 36px;
        overflow: hidden;
        border-radius: 16px;
        color: white;
        background: linear-gradient(135deg, #204e3b 0%, #2e6b52 50%, #448268 100%);
        box-shadow: 0 10px 25px rgba(32, 78, 59, 0.15);
    }
    .laporan-header-content { position: relative; z-index: 2; }
    .laporan-eyebrow { display: block; margin-bottom: 8px; color: #bce3cf; font-size: 10px; font-weight: 700; letter-spacing: 1.5px; }
    .laporan-title { display: flex; align-items: center; gap: 12px; margin: 0; color: #fff; font-size: 24px; font-weight: 800; }
    .laporan-subtitle { max-width: 650px; margin: 8px 0 0; color: rgba(255, 255, 255, 0.88); font-size: 12.5px; line-height: 1.6; }
    .laporan-date { display: inline-flex; align-items: center; gap: 7px; padding: 7px 12px; border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 8px; background: rgba(255, 255, 255, 0.12); color: white; font-size: 11px; }
    .laporan-header-icon { position: relative; z-index: 2; margin-right: 35px; color: rgba(255, 255, 255, 0.18); font-size: 90px; }
    .section-heading { display: flex; justify-content: space-between; align-items: center; margin-top: 25px; }
    .section-eyebrow { display: block; margin-bottom: 4px; color: var(--laporan-medium); font-size: 9.5px; font-weight: 800; letter-spacing: 1.3px; }
    .section-heading h5 { margin: 0; color: var(--laporan-dark); font-size: 17px; font-weight: 800; }
    .section-heading p { margin: 4px 0 0; color: var(--laporan-muted); font-size: 11px; }
    .section-icon { display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 12px; background: var(--laporan-soft); color: var(--laporan-green); font-size: 18px; }
    .statistik-card { position: relative; height: 100%; min-height: 155px; padding: 20px; border: 1px solid var(--laporan-border); border-radius: 14px; background: #fff; }
    .statistik-top { display: flex; justify-content: space-between; align-items: center; }
    .statistik-icon { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; background: var(--laporan-soft); color: var(--laporan-green); font-size: 18px; }
    .statistik-label { padding: 4px 8px; border-radius: 20px; background: var(--laporan-light); color: var(--laporan-green); font-size: 8px; font-weight: 800; }
    .statistik-number { margin-top: 10px; color: var(--laporan-dark); font-size: 26px; font-weight: 800; }
    .statistik-title { margin-top: 4px; color: var(--laporan-text); font-size: 12px; font-weight: 750; }
    .statistik-description { margin: 2px 0 0; color: var(--laporan-muted); font-size: 10px; }
</style>

@endsection

@push('scripts')
<script>
    // Jika Anda memakai plugin Select2 pada layout admin, aktifkan baris ini:
    // $(document).ready(function() {
    //     $('.select2-custom').select2();
    // });
</script>
@endpush