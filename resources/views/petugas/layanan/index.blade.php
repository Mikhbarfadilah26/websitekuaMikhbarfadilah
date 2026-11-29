@extends('layouts.apppetugas')

@section('title', 'Kelola Layanan')

@section('content')

@php
    use Illuminate\Support\Str;
@endphp

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="layanan-header shadow-sm mb-4">
        <div>
            <div class="layanan-header-title">
                <i class="bi bi-grid-fill me-2"></i>
                Kelola Layanan
            </div>
            <div class="layanan-header-subtitle">
                Kelola daftar layanan dan informasi KUA Karang Baru.
            </div>
        </div>

        <a href="{{ route('petugas.layanan.create') }}" class="btn btn-light text-primary fw-bold shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Layanan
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
                <i class="bi bi-table me-2 text-primary"></i> Daftar Layanan
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-navy text-white">
                        <tr>
                            <th width="60" class="py-3 ps-4">No.</th>
                            <th width="100" class="py-3">Gambar</th>
                            <th class="py-3">Judul Layanan</th>
                            <th class="py-3">Isi / Deskripsi</th>
                            <th width="140" class="py-3 pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($layanan as $index => $item)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    {{ $layanan->firstItem() + $index }}
                                </td>
                                <td>
                                    @php
                                        $gambarPath = null;
                                        if ($item->gambar) {
                                            if (file_exists(public_path($item->gambar))) {
                                                $gambarPath = asset($item->gambar);
                                            } elseif (file_exists(public_path('foto/layanan/' . $item->gambar))) {
                                                $gambarPath = asset('foto/layanan/' . $item->gambar);
                                            }
                                        }
                                    @endphp

                                    @if($gambarPath)
                                        <img src="{{ $gambarPath }}"
                                             alt="Gambar Layanan"
                                             class="rounded shadow-sm"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-primary shadow-sm"
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-grid-fill fs-5"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->judul }}</strong>
                                </td>
                                <td>
                                    <span class="text-muted">{{ Str::limit(strip_tags($item->isi), 80) }}</span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('petugas.layanan.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning text-dark px-2 py-1"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('petugas.layanan.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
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
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-grid display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada data layanan yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($layanan->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $layanan->links() }}
            </div>
        @endif
    </div>

</div>

<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
    }
    .layanan-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .layanan-header-title { font-size: 22px; font-weight: 700; }
    .layanan-header-subtitle { font-size: 13px; opacity: .88; margin-top: 4px; }
    .table-navy { background-color: var(--navy-dark) !important; }
    .table-navy th { background-color: var(--navy-dark) !important; color: #fff !important; border-color: #334155 !important; }
</style>
@endsection