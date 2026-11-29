@extends('layouts.apppetugas')

@section('title', 'Saran & Pengaduan Masyarakat')

@section('content')

@php
    use Illuminate\Support\Str;
@endphp

<div class="container-fluid px-4 py-4 halaman-saran">

    {{-- HEADER --}}
    <div class="header-saran mb-4 shadow-sm">
        <div class="header-content">
            <span class="header-label">
                PUSAT INFORMASI MASYARAKAT
            </span>
            <h3>Saran & Pengaduan</h3>
            <p>Kelola saran, pengaduan, dan pertanyaan umum yang disampaikan oleh masyarakat.</p>
            <div class="header-info">
                <i class="bi bi-shield-check"></i>
                Panel Pengelolaan Pesan & Aspirasi Petugas
            </div>
        </div>
        <div class="header-icon">
            <i class="bi bi-chat-square-heart"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card filter-card border-0 mb-4 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="filter-heading mb-3">
                <div class="filter-heading-icon">
                    <i class="bi bi-funnel-fill"></i>
                </div>
                <div>
                    <h6>Filter dan Pencarian</h6>
                    <p>Temukan pesan berdasarkan kata kunci dan status.</p>
                </div>
            </div>

            <form action="{{ route('petugas.saran.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6 col-md-6">
                        <label class="form-label fw-semibold">Cari Pesan</label>
                        <div class="input-group search-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Nama pengirim atau isi pesan..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-semibold">Status Pesan</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="baru" {{ request('status') === 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="dibaca" {{ request('status') === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                            <option value="dibalas" {{ request('status') === 'dibalas' ? 'selected' : '' }}>Dibalas</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-navy flex-grow-1">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('petugas.saran.index') }}" class="btn btn-light border px-3" title="Reset filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA SARAN --}}
    <div class="card table-card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header table-card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <div class="table-heading d-flex align-items-center gap-3">
                <div class="table-heading-icon">
                    <i class="bi bi-inbox-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Daftar Saran & Pengaduan</h5>
                    <small class="text-muted">Total data ditemukan: <strong>{{ $saran->total() }}</strong> pesan</small>
                </div>
            </div>
            <span class="badge bg-light text-primary border px-3 py-2 fw-semibold">Data Aspirasi</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-navy text-white">
                        <tr>
                            <th class="text-center py-3 ps-3 rounded-start" width="5%">No</th>
                            <th class="py-3" width="25%">Pengirim</th>
                            <th class="py-3" width="35%">Isi Pesan / Pertanyaan</th>
                            <th class="py-3" width="15%">Status</th>
                            <th class="py-3" width="15%">Tanggal</th>
                            <th class="text-center py-3 pe-3 rounded-end" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($saran as $index => $item)
                            <tr>
                                <td class="text-center ps-3">
                                    <span class="fw-semibold">{{ $saran->firstItem() + $index }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="sender-avatar bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; min-width: 35px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">{{ $item->user->nama ?? $item->user->name ?? 'Pengguna' }}</strong>
                                            <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-secondary">{{ Str::limit(strip_tags($item->isi_saran ?? $item->pesan ?? '-'), 70) }}</span>
                                </td>
                                <td>
                                    @if($item->status === 'baru')
                                        <span class="badge bg-warning text-dark px-2 py-1">Baru</span>
                                    @elseif($item->status === 'dibaca')
                                        <span class="badge bg-info text-dark px-2 py-1">Dibaca</span>
                                    @elseif($item->status === 'dibalas')
                                        <span class="badge bg-success px-2 py-1">Dibalas</span>
                                    @else
                                        <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $item->created_at->format('H:i') }} WIB</small>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('petugas.saran.show', $item->id) }}" class="btn btn-sm btn-navy px-2 py-1" title="Lihat detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <form action="{{ route('petugas.saran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus data">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada saran atau pengaduan masyarakat yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($saran->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $saran->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
        --navy-soft: #eff6ff;
    }

    .header-saran {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 28px 32px;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
    }

    .header-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #93c5fd;
        display: block;
        margin-bottom: 6px;
    }

    .header-saran h3 {
        font-size: 24px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .header-saran p {
        font-size: 13px;
        opacity: .88;
        margin: 0;
    }

    .header-info {
        margin-top: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        background: rgba(255,255,255,.12);
        padding: 5px 10px;
        border-radius: 6px;
    }

    .header-icon {
        font-size: 70px;
        opacity: .2;
    }

    .filter-heading-icon {
        width: 38px;
        height: 38px;
        background: var(--navy-soft);
        color: var(--navy-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 16px;
    }

    .table-heading-icon {
        width: 42px;
        height: 42px;
        background: var(--navy-soft);
        color: var(--navy-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .table-navy {
        background-color: var(--navy-dark) !important;
    }
    .table-navy th {
        background-color: var(--navy-dark) !important;
        color: #fff !important;
        border-color: #334155 !important;
    }

    .btn-navy {
        background-color: var(--navy-primary);
        color: #fff;
        border: none;
    }
    .btn-navy:hover {
        background-color: var(--navy-dark);
        color: #fff;
    }
</style>
@endsection