
@extends('layouts.apppetugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

<div class="container-fluid px-4 py-4 kua-dashboard">

    {{-- HEADER DASHBOARD --}}
    <section class="dashboard-welcome shadow-sm mb-4">
        <div class="welcome-left">
            <div class="welcome-admin-photo">
                <img src="{{ $fotoPetugas }}"
                     alt="Foto Petugas"
                     onerror="this.onerror=null;this.src='{{ asset('foto/landing/7.png') }}';">
            </div>

            <div class="welcome-information">
                <div class="welcome-greeting">PANEL PETUGAS KUA</div>
                <h3>Selamat Datang, {{ $namaPetugas }}</h3>
                <p>
                    Kelola data pelayanan, berita, dan verifikasi permohonan
                    masyarakat Kecamatan Karang Baru melalui panel ini.
                </p>
                <div class="welcome-date">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $waktu }}
                </div>
            </div>
        </div>

        <div class="welcome-decoration">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
    </section>


    {{-- STATISTIK --}}
    <section class="dashboard-section mb-4">
        <div class="dashboard-section-heading d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="section-eyebrow">RINGKASAN DATA</span>
                <h5 class="fw-bold mb-0 text-dark">Statistik Sistem</h5>
                <p class="text-muted small mb-0">
                    Informasi rekapitulasi data aktif dalam sistem.
                </p>
            </div>
            <div class="section-heading-icon">
                <i class="bi bi-bar-chart-line-fill"></i>
            </div>
        </div>

        <div class="row g-3">

            {{-- BERITA --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-newspaper"></i></div>
                        <span class="stat-category">Publikasi</span>
                    </div>
                    <div class="stat-number">{{ number_format($totalBerita) }}</div>
                    <div class="stat-title">Total Berita</div>
                    <div class="stat-description">Artikel tersimpan</div>
                </div>
            </div>

            {{-- KOMENTAR --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-chat-left-text-fill"></i></div>
                        <span class="stat-category">Umpan Balik</span>
                    </div>
                    <div class="stat-number text-warning">
                        {{ number_format($totalKomentar) }}
                    </div>
                    <div class="stat-title">Komentar Belum Dibalas</div>
                    <div class="stat-description">Perlu tanggapan petugas</div>
                </div>
            </div>

            {{-- MASYARAKAT --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <span class="stat-category">Pengguna</span>
                    </div>
                    <div class="stat-number">
                        {{ number_format($totalMasyarakat) }}
                    </div>
                    <div class="stat-title">Total Masyarakat</div>
                    <div class="stat-description">Akun terdaftar</div>
                </div>
            </div>

            {{-- PERMOHONAN --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <span class="stat-category">Layanan</span>
                    </div>
                    <div class="stat-number text-success">
                        {{ number_format($totalPermohonan) }}
                    </div>
                    <div class="stat-title">Total Permohonan</div>
                    <div class="stat-description">Permohonan layanan masuk</div>
                </div>
            </div>

            {{-- LAYANAN --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-grid-fill"></i></div>
                        <span class="stat-category">Fitur</span>
                    </div>
                    <div class="stat-number">{{ number_format($totalLayanan) }}</div>
                    <div class="stat-title">Total Layanan</div>
                    <div class="stat-description">Layanan aktif KUA</div>
                </div>
            </div>

            {{-- PERSYARATAN --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-card-checklist"></i></div>
                        <span class="stat-category">Dokumen</span>
                    </div>
                    <div class="stat-number">
                        {{ number_format($totalPersyaratan) }}
                    </div>
                    <div class="stat-title">Total Persyaratan</div>
                    <div class="stat-description">Syarat berkas layanan</div>
                </div>
            </div>

            {{-- SARAN / PERTANYAAN --}}
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stat-card shadow-sm">
                    <div class="stat-top">
                        <div class="stat-icon"><i class="bi bi-chat-dots-fill"></i></div>
                        <span class="stat-category">Aspirasi</span>
                    </div>
                    <div class="stat-number text-danger">
                        {{ number_format($totalPertanyaan) }}
                    </div>
                    <div class="stat-title">Pertanyaan Baru</div>
                    <div class="stat-description">Belum dibalas</div>
                </div>
            </div>

        </div>
    </section>


    {{-- MODUL PETUGAS --}}
    <section class="dashboard-section mb-4">

        <div class="dashboard-section-heading d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="section-eyebrow">NAVIGASI CEPAT</span>
                <h5 class="fw-bold mb-0 text-dark">Modul Petugas</h5>
                <p class="text-muted small mb-0">
                    Akses cepat menu pengelolaan operasional.
                </p>
            </div>

            <div class="section-heading-icon">
                <i class="bi bi-window-stack"></i>
            </div>
        </div>

        <div class="row g-3">

            {{-- BERITA --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.berita.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-newspaper"></i>
                    </div>

                    <div class="module-content">
                        <h6>Kelola Berita</h6>
                        <p>Publikasikan informasi dan kegiatan terbaru KUA.</p>
                        <span class="module-count">{{ $totalBerita }} Berita</span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

            {{-- KOMENTAR --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.komentar.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-chat-left-text-fill"></i>
                    </div>

                    <div class="module-content">
                        <h6>Komentar Berita</h6>
                        <p>Tanggapi diskusi atau pertanyaan berita dari masyarakat.</p>
                        <span class="module-count text-danger">
                            {{ $totalKomentar }} Belum dibalas
                        </span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

            {{-- MASYARAKAT --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.masyarakat.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="module-content">
                        <h6>Kelola Masyarakat</h6>
                        <p>Kelola data akun serta verifikasi masyarakat.</p>
                        <span class="module-count">
                            {{ $totalMasyarakat }} Pengguna
                        </span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

            {{-- PERMOHONAN --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.permohonan.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>

                    <div class="module-content">
                        <h6>Kelola Permohonan</h6>
                        <p>Periksa, verifikasi, dan kelola permohonan layanan masyarakat.</p>
                        <span class="module-count text-success">
                            {{ $totalPermohonan }} Permohonan
                        </span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

            {{-- LAYANAN --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.layanan.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-grid-fill"></i>
                    </div>

                    <div class="module-content">
                        <h6>Kelola Layanan</h6>
                        <p>Atur daftar dan deskripsi layanan KUA.</p>
                        <span class="module-count">
                            {{ $totalLayanan }} Layanan
                        </span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

            {{-- PERSYARATAN --}}
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('petugas.persyaratan.index') }}"
                   class="module-card shadow-sm">

                    <div class="module-icon">
                        <i class="bi bi-card-checklist"></i>
                    </div>

                    <div class="module-content">
                        <h6>Kelola Persyaratan</h6>
                        <p>Tentukan berkas syarat untuk setiap layanan.</p>
                        <span class="module-count">
                            {{ $totalPersyaratan }} Persyaratan
                        </span>
                    </div>

                    <div class="module-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            </div>

        </div>
    </section>

</div>


{{-- STYLE DASHBOARD --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
        --navy-soft: #eff6ff;
        --navy-light: #f8fafc;
        --navy-border: #e2e8f0;
    }

    .kua-dashboard {
        color: #1e293b;
    }

    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 30px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        overflow: hidden;
    }

    .welcome-left {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .welcome-admin-photo {
        width: 85px;
        height: 85px;
        min-width: 85px;
        padding: 3px;
        border-radius: 50%;
        background: rgba(255,255,255,.2);
        border: 2px solid rgba(255,255,255,.6);
    }

    .welcome-admin-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .welcome-greeting {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #93c5fd;
        margin-bottom: 6px;
    }

    .dashboard-welcome h3 {
        font-size: 22px;
        font-weight: 750;
        margin-bottom: 6px;
        color: #fff;
    }

    .dashboard-welcome p {
        margin: 0;
        font-size: 13px;
        opacity: .9;
    }

    .welcome-date {
        display: inline-flex;
        align-items: center;
        margin-top: 12px;
        padding: 6px 12px;
        border-radius: 8px;
        background: rgba(255,255,255,.15);
        font-size: 11px;
    }

    .welcome-decoration {
        position: absolute;
        right: 30px;
        font-size: 110px;
        color: rgba(255,255,255,.08);
        z-index: 1;
    }

    .section-eyebrow {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: var(--navy-primary);
        display: block;
        margin-bottom: 3px;
    }

    .section-heading-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--navy-primary);
        background: var(--navy-soft);
        font-size: 18px;
    }

    .stat-card {
        height: 100%;
        padding: 18px;
        background: #fff;
        border: 1px solid var(--navy-border);
        border-radius: 14px;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(30,58,138,.08);
        border-color: #93c5fd;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--navy-soft);
        color: var(--navy-primary);
        font-size: 16px;
    }

    .stat-category {
        font-size: 9px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
    }

    .stat-number {
        font-size: 24px;
        font-weight: 750;
        color: var(--navy-dark);
        margin-top: 12px;
    }

    .stat-title {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-top: 2px;
    }

    .stat-description {
        font-size: 10px;
        color: #64748b;
        margin-top: 2px;
    }

    .module-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        height: 100%;
        padding: 18px;
        border: 1px solid var(--navy-border);
        border-radius: 14px;
        background: #fff;
        text-decoration: none;
        transition: .2s ease;
    }

    .module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(30,58,138,.09);
        border-color: #93c5fd;
    }

    .module-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--navy-soft);
        color: var(--navy-primary);
        font-size: 18px;
    }

    .module-content {
        flex: 1;
    }

    .module-content h6 {
        font-size: 13px;
        font-weight: 700;
        color: var(--navy-dark);
        margin-bottom: 4px;
    }

    .module-content p {
        font-size: 10px;
        color: #64748b;
        margin: 0;
        line-height: 1.5;
    }

    .module-count {
        display: inline-block;
        margin-top: 8px;
        padding: 4px 8px;
        border-radius: 6px;
        background: var(--navy-soft);
        color: var(--navy-primary);
        font-size: 9px;
        font-weight: 700;
    }

    .module-arrow {
        color: #94a3b8;
        font-size: 14px;
        transition: .2s;
    }

    .module-card:hover .module-arrow {
        color: var(--navy-primary);
        transform: translate(2px,-2px);
    }

    @media(max-width: 576px) {
        .dashboard-welcome {
            padding: 20px;
        }

        .welcome-left {
            align-items: flex-start;
            gap: 12px;
        }

        .welcome-admin-photo {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }

        .dashboard-welcome h3 {
            font-size: 17px;
        }

        .dashboard-welcome p {
            font-size: 11px;
        }

        .welcome-decoration {
            right: 10px;
            font-size: 65px;
        }
    }
</style>

@endsection
