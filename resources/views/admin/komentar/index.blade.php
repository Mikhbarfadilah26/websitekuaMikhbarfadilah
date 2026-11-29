
@extends('layouts.appadmin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Komentar & Pertanyaan Berita</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Komentar Berita</li>
    </ol>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4 shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <i class="bi bi-chat-dots-fill me-1"></i>
                Daftar Pertanyaan / Komentar dari Masyarakat
            </div>

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('admin.komentar.index') }}"
                  method="GET"
                  class="d-flex gap-2 flex-wrap">

                <select name="status"
                        class="form-select form-select-sm"
                        onchange="this.form.submit()">

                    <option value="">Semua Status</option>

                    <option value="belum"
                        {{ request('status') == 'belum' ? 'selected' : '' }}>
                        Belum Dibalas
                    </option>

                    <option value="sudah"
                        {{ request('status') == 'sudah' ? 'selected' : '' }}>
                        Sudah Dibalas
                    </option>
                </select>

                <input type="text"
                       name="search"
                       class="form-control form-control-sm"
                       placeholder="Cari komentar/berita/pengguna..."
                       value="{{ request('search') }}">

                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-search"></i>
                </button>

                @if(request('search') || request('status'))
                    <a href="{{ route('admin.komentar.index') }}"
                       class="btn btn-sm btn-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="18%">Judul Berita</th>
                            <th width="15%">Pengguna</th>
                            <th width="23%">Isi Komentar / Pertanyaan</th>
                            <th width="27%">Tanggapan</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($komentar as $item)

                            <tr>
                                {{-- Nomor --}}
                                <td>
                                    {{ $komentar->firstItem() + $loop->index }}
                                </td>

                                {{-- Berita --}}
                                <td>
                                    @if($item->berita)
                                        <a href="{{ route('berita.detail', $item->berita->slug) }}"
                                           target="_blank"
                                           class="text-decoration-none fw-semibold">
                                            {{ $item->berita->judul }}
                                        </a>
                                    @else
                                        <span class="text-muted">
                                            Berita Dihapus
                                        </span>
                                    @endif
                                </td>

                                {{-- Pengguna --}}
                                <td>
                                    <strong>
                                        {{ $item->masyarakat->nama ?? 'Pengguna Tidak Dikenal' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $item->masyarakat->email ?? '-' }}
                                    </small>
                                </td>

                                {{-- Isi Komentar --}}
                                <td>
                                    <p class="mb-1">
                                        {{ $item->isi_komentar }}
                                    </p>

                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $item->created_at?->diffForHumans() ?? '-' }}
                                    </small>
                                </td>

                                {{-- Tanggapan --}}
                                <td>
                                    @if($item->tanggapan)

                                        <div class="p-2 bg-light border rounded">

                                            <p class="mb-2 small">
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
                                            </p>

                                            <p class="mb-2">
                                                {{ $item->tanggapan }}
                                            </p>

                                            <span class="badge bg-success">
                                                Sudah Dibalas
                                            </span>

                                        </div>

                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Belum Dibalas
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        {{-- Tombol Balas --}}
                                        <button type="button"
                                                class="btn btn-sm btn-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#balasModal{{ $item->id }}"
                                                title="Balas Komentar">

                                            <i class="bi bi-reply-fill"></i>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.komentar.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus Komentar">

                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-chat-square-text fs-2 text-muted"></i>
                                    <p class="mb-0 mt-2">
                                        Belum ada komentar atau pertanyaan masuk.
                                    </p>
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $komentar->links() }}
            </div>

        </div>
    </div>
</div>

{{-- Modal Balas Komentar --}}
@foreach($komentar as $item)

    <div class="modal fade"
         id="balasModal{{ $item->id }}"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form action="{{ route('admin.komentar.balas', $item->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-reply-fill me-1"></i>
                            Balas Pertanyaan Masyarakat
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label text-muted small">
                                Nama Pengguna
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $item->masyarakat->nama ?? 'Pengguna Tidak Dikenal' }}"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">
                                Pertanyaan / Komentar
                            </label>

                            <div class="p-3 bg-light border rounded">
                                {{ $item->isi_komentar }}
                            </div>
                        </div>

                        @if($item->tanggapan)
                            <div class="mb-3">
                                <label class="form-label text-muted small">
                                    Balasan Sebelumnya
                                </label>

                                <div class="p-3 bg-light border rounded">
                                    <strong>
                                        @if($item->dibalas_oleh === 'admin')
                                            Admin KUA
                                        @elseif($item->dibalas_oleh === 'petugas')
                                            Petugas KUA
                                        @else
                                            KUA
                                        @endif
                                    </strong>

                                    <p class="mb-0 mt-1">
                                        {{ $item->tanggapan }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">
                                Tanggapan Admin
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="tanggapan"
                                      class="form-control"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Tuliskan tanggapan admin..."
                                      required>{{ $item->tanggapan }}</textarea>

                            <small class="text-muted">
                                Maksimal 2000 karakter.
                            </small>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                                class="btn btn-primary btn-sm">

                            <i class="bi bi-send-fill me-1"></i>
                            Kirim Tanggapan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

@endforeach

@endsection
