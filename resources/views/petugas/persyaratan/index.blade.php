@extends('layouts.apppetugas')

@section('title', 'Kelola Persyaratan')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="persyaratan-header shadow-sm mb-4">
        <div>
            <div class="persyaratan-header-title">
                <i class="bi bi-card-checklist me-2"></i>
                Kelola Persyaratan
            </div>
            <div class="persyaratan-header-subtitle">
                Kelola dokumen persyaratan untuk setiap layanan KUA Karang Baru.
            </div>
        </div>

        <a href="{{ route('petugas.persyaratan.create') }}" class="btn btn-light text-primary fw-bold shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Persyaratan
        </a>
    </div>


    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- KELOMPOKKAN BERDASARKAN LAYANAN --}}
    @php
        $kelompokPersyaratan = $persyaratan->groupBy(function ($item) {
            return $item->layanan->id ?? 0;
        });
    @endphp


    {{-- CARD UTAMA --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-folder-check text-primary me-2"></i> Daftar Persyaratan Berdasarkan Layanan
            </h5>
        </div>


        <div class="card-body p-4">

            @forelse($kelompokPersyaratan as $layananId => $items)

                @php
                    $layanan = $items->first()->layanan;
                    $collapseId = 'layanan-' . $layananId;
                @endphp


                {{-- JUDUL LAYANAN & DROPDOWN --}}
                <div class="border rounded-3 mb-3 overflow-hidden shadow-sm">

                    <div class="d-flex align-items-center justify-content-between bg-light p-3">

                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                <i class="bi bi-folder2-open fs-5"></i>
                            </div>

                            <div>
                                <div class="fw-bold fs-6 text-dark">
                                    {{ $layanan->judul ?? 'Layanan Tidak Diketahui' }}
                                </div>
                                <small class="text-muted">
                                    {{ $items->count() }} persyaratan terdaftar
                                </small>
                            </div>
                        </div>


                        {{-- TOMBOL BUKA/TUTUP --}}
                        <button type="button"
                            class="btn btn-sm btn-outline-navy"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="false"
                            aria-controls="{{ $collapseId }}">
                            <i class="bi bi-chevron-down me-1"></i> Lihat Persyaratan
                        </button>

                    </div>


                    {{-- ISI DROPDOWN --}}
                    <div id="{{ $collapseId }}" class="collapse">
                        <div class="p-3 bg-white border-top">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-navy text-white">
                                        <tr>
                                            <th width="60" class="text-center py-2 rounded-start">No</th>
                                            <th class="py-2">Nama Persyaratan</th>
                                            <th width="40%" class="py-2">Keterangan</th>
                                            <th width="120" class="text-center py-2 rounded-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $item)
                                            <tr>
                                                <td class="text-center fw-semibold">
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td>
                                                    <span class="fw-semibold text-dark">
                                                        {{ $item->nama_persyaratan }}
                                                    </span>
                                                </td>

                                                <td>
                                                    @if($item->keterangan)
                                                        <span class="text-secondary">{{ $item->keterangan }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>

                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        {{-- EDIT --}}
                                                        <a href="{{ route('petugas.persyaratan.edit', $item->id) }}"
                                                            class="btn btn-sm btn-warning text-dark px-2 py-1"
                                                            title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        {{-- HAPUS --}}
                                                        <form action="{{ route('petugas.persyaratan.destroy', $item->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus persyaratan ini?');">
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
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

            @empty

                {{-- DATA KOSONG --}}
                <div class="text-center py-5">
                    <i class="bi bi-card-checklist display-4 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum ada persyaratan</h5>
                    <p class="text-muted mb-3">Silakan tambahkan persyaratan baru untuk layanan KUA.</p>
                    <a href="{{ route('petugas.persyaratan.create') }}" class="btn btn-navy">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Persyaratan
                    </a>
                </div>

            @endforelse

        </div>

    </div>

</div>


{{-- STYLE NAVY THEME --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
    }

    .persyaratan-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .persyaratan-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .persyaratan-header-subtitle {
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

    .btn-outline-navy {
        color: var(--navy-primary);
        border-color: var(--navy-primary);
        background: #fff;
    }

    .btn-outline-navy:hover {
        background-color: var(--navy-primary);
        color: #fff;
    }
</style>
@endsection