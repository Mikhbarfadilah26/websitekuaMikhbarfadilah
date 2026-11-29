@extends('layouts.apppetugas')

@section('title', 'Kelola Berita')

@section('content')

@php
    use Illuminate\Support\Str;
@endphp

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="berita-header shadow-sm mb-4">
        <div>
            <div class="berita-header-title">
                <i class="bi bi-newspaper me-2"></i>
                Kelola Berita
            </div>
            <div class="berita-header-subtitle">
                Kelola informasi dan berita KUA Karang Baru.
            </div>
        </div>

        <a href="{{ route('petugas.berita.create') }}" class="btn btn-light text-primary fw-bold shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Berita
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-table me-2 text-primary"></i> Daftar Berita
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-navy text-white">
                        <tr>
                            <th width="60" class="py-3 ps-4">No.</th>
                            <th width="120" class="py-3">Foto</th>
                            <th class="py-3">Judul Berita</th>
                            <th class="py-3">Slug</th>
                            <th width="180" class="py-3">Tanggal</th>
                            <th width="140" class="py-3 pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($berita as $index => $item)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    {{ $berita->firstItem() + $index }}
                                </td>
                                <td>
                                    @php
                                        $fotoPath = null;
                                        // Cek kolom 'foto' atau 'gambar'
                                        $namaFile = $item->foto ?? $item->gambar ?? null;

                                        if ($namaFile) {
                                            if (file_exists(public_path($namaFile))) {
                                                $fotoPath = asset($namaFile);
                                            } elseif (file_exists(public_path('foto/berita/' . $namaFile))) {
                                                $fotoPath = asset('foto/berita/' . $namaFile);
                                            } elseif (file_exists(public_path('storage/' . $namaFile))) {
                                                $fotoPath = asset('storage/' . $namaFile);
                                            }
                                        }
                                    @endphp

                                    @if($fotoPath)
                                        <img src="{{ $fotoPath }}"
                                             alt="Foto Berita"
                                             class="rounded shadow-sm"
                                             style="width: 65px; height: 65px; object-fit: cover;">
                                    @else
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted shadow-sm"
                                             style="width: 65px; height: 65px;">
                                            <i class="bi bi-image fs-4"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->judul }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $item->slug }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('petugas.berita.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning text-dark px-2 py-1"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('petugas.berita.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger px-2 py-1"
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
                                    <i class="bi bi-newspaper display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada data berita yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($berita->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $berita->links() }}
            </div>
        @endif
    </div>

</div>

{{-- STYLE NAVY THEME --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
    }

    .berita-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .berita-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .berita-header-subtitle {
        margin-top: 4px;
        font-size: 13px;
        opacity: .88;
    }

    .table-navy {
        background-color: var(--navy-dark) !important;
    }

    .table-navy th {
        background-color: var(--navy-dark) !important;
        color: #fff !important;
        border-color: #334155 !important;
        font-weight: 600;
    }
</style>
@endsection