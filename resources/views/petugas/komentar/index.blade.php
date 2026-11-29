
@extends('layouts.apppetugas')

@section('title', 'Komentar Berita | Petugas KUA')

@section('content')

@php
    use Illuminate\Support\Str;
@endphp

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="komentar-header shadow-sm mb-4">
        <div>
            <div class="komentar-header-title">
                <i class="bi bi-chat-left-text-fill me-2"></i>
                Kelola Komentar Berita
            </div>
            <div class="komentar-header-subtitle">
                Tanggapi komentar dan pertanyaan masyarakat pada artikel berita KUA.
            </div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-3 mb-4">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER & PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('petugas.komentar.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold text-dark">
                            Cari Komentar / Berita
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Kata kunci komentar, judul berita, atau pengirim..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">
                            Status Tanggapan
                        </label>

                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>
                                Belum Dibalas
                            </option>
                            <option value="sudah" {{ request('status') === 'sudah' ? 'selected' : '' }}>
                                Sudah Dibalas
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-navy flex-grow-1">
                                <i class="bi bi-funnel me-1"></i>
                                Filter
                            </button>

                            <a href="{{ route('petugas.komentar.index') }}"
                               class="btn btn-light border px-3"
                               title="Reset">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL KOMENTAR --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-chat-dots me-2 text-primary"></i>
                Daftar Komentar Masuk
            </h5>

            <span class="badge bg-light text-primary border px-3 py-2">
                Total: {{ $komentar->total() }} Komentar
            </span>

        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-navy text-white">
                        <tr>
                            <th class="py-3 ps-4" width="5%">No</th>
                            <th class="py-3" width="20%">Pengirim</th>
                            <th class="py-3" width="22%">Artikel Berita</th>
                            <th class="py-3" width="28%">Komentar & Tanggapan</th>
                            <th class="py-3" width="12%">Status</th>
                            <th class="py-3 pe-4 text-center" width="13%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($komentar as $index => $item)

                            <tr>

                                {{-- NOMOR --}}
                                <td class="ps-4 fw-semibold">
                                    {{ $komentar->firstItem() + $index }}
                                </td>

                                {{-- PENGIRIM --}}
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                    </div>

                                    <small class="text-muted d-block">
                                        {{ $item->masyarakat->email ?? '-' }}
                                    </small>

                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $item->created_at?->format('d M Y, H:i') ?? '-' }}
                                    </small>
                                </td>

                                {{-- ARTIKEL BERITA --}}
                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ Str::limit($item->berita->judul ?? 'Berita telah dihapus', 45) }}
                                    </span>
                                </td>

                                {{-- KOMENTAR DAN TANGGAPAN --}}
                                <td>
                                    <div class="text-dark mb-2">
                                        "{{ Str::limit($item->isi_komentar, 80) }}"
                                    </div>

                                    @if($item->tanggapan)

                                        <div class="p-2 bg-light rounded-2 border-start border-primary border-3 small">

                                            <div class="mb-1">
                                                <strong>Penanggap:</strong>

                                                @if($item->dibalas_oleh === 'admin')
                                                    <span class="badge bg-primary">
                                                        Admin KUA
                                                    </span>
                                                @elseif($item->dibalas_oleh === 'petugas')
                                                    <span class="badge bg-info text-dark">
                                                        Petugas KUA
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        KUA
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="text-secondary">
                                                {{ Str::limit($item->tanggapan, 100) }}
                                            </div>

                                        </div>

                                    @else

                                        <small class="text-muted">
                                            Belum ada tanggapan.
                                        </small>

                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($item->tanggapan)

                                        <span class="badge bg-success px-2 py-1">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Dibalas
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark px-2 py-1">
                                            <i class="bi bi-hourglass-split me-1"></i>
                                            Belum Dibalas
                                        </span>

                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center pe-4">

                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        <button type="button"
                                                class="btn btn-sm btn-navy px-2 py-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#balasModal{{ $item->id }}"
                                                title="Balas Komentar">

                                            <i class="bi bi-reply-fill me-1"></i>
                                            Balas
                                        </button>

                                        <form action="{{ route('petugas.komentar.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger px-2 py-1"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-chat-square-dots display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada komentar berita yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if($komentar->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $komentar->links() }}
            </div>
        @endif

    </div>

</div>

{{-- MODAL BALAS KOMENTAR --}}
@foreach($komentar as $item)

    <div class="modal fade"
         id="balasModal{{ $item->id }}"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <form action="{{ route('petugas.komentar.balas', $item->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="modal-header bg-navy text-white">

                        <h5 class="modal-title fw-bold fs-6">
                            <i class="bi bi-reply-all-fill me-1"></i>
                            Tanggapi Komentar
                        </h5>

                        <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body p-4">

                        {{-- NAMA PENGGUNA --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">
                                Nama Pengirim
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $item->masyarakat->nama ?? 'Masyarakat' }}"
                                   readonly>
                        </div>

                        {{-- KOMENTAR --}}
                        <div class="p-3 bg-light rounded-3 mb-3 border">

                            <small class="text-muted d-block mb-1">
                                Komentar masyarakat:
                            </small>

                            <p class="mb-0 text-dark fst-italic">
                                "{{ $item->isi_komentar }}"
                            </p>

                        </div>

                        {{-- BALASAN SEBELUMNYA --}}
                        @if($item->tanggapan)

                            <div class="mb-3">

                                <label class="form-label fw-semibold text-dark">
                                    Balasan Sebelumnya
                                </label>

                                <div class="p-3 bg-light rounded-3 border">

                                    <div class="mb-2">
                                        <strong>Penanggap:</strong>

                                        @if($item->dibalas_oleh === 'admin')
                                            <span class="badge bg-primary">
                                                Admin KUA
                                            </span>
                                        @elseif($item->dibalas_oleh === 'petugas')
                                            <span class="badge bg-info text-dark">
                                                Petugas KUA
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                KUA
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mb-0 text-dark">
                                        {{ $item->tanggapan }}
                                    </p>

                                </div>

                            </div>

                        @endif

                        {{-- INPUT TANGGAPAN --}}
                        <div class="mb-2">

                            <label class="form-label fw-semibold text-dark">
                                Tanggapan Petugas
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="tanggapan"
                                      class="form-control"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Tulis balasan atau jawaban untuk masyarakat..."
                                      required>{{ $item->tanggapan }}</textarea>

                            <small class="text-muted">
                                Maksimal 2000 karakter.
                            </small>

                        </div>

                    </div>

                    <div class="modal-footer bg-light px-4 py-3">

                        <button type="button"
                                class="btn btn-sm btn-secondary"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                                class="btn btn-sm btn-navy px-4">

                            <i class="bi bi-send-fill me-1"></i>
                            Kirim Tanggapan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endforeach

<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
    }

    .komentar-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
    }

    .komentar-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .komentar-header-subtitle {
        margin-top: 4px;
        font-size: 13px;
        opacity: .88;
    }

    .table-navy th {
        background-color: var(--navy-dark) !important;
        color: #fff !important;
        border-color: #334155 !important;
        font-weight: 600;
    }

    .bg-navy {
        background-color: var(--navy-dark) !important;
    }

    .btn-navy {
        background-color: var(--navy-primary);
        color: #fff;
        border: none;
        transition: 0.2s ease;
    }

    .btn-navy:hover {
        background-color: var(--navy-dark);
        color: #fff;
    }
</style>

@endsection
