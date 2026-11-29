@extends('layouts.apppetugas')

@section('title', 'Kelola Masyarakat')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="masyarakat-header shadow-sm mb-4">
        <div>
            <div class="masyarakat-header-title">
                <i class="bi bi-people-fill me-2"></i>
                Kelola Masyarakat
            </div>
            <div class="masyarakat-header-subtitle">
                Kelola data dan verifikasi pendaftaran masyarakat sistem KUA
            </div>
        </div>

        <a href="{{ route('petugas.masyarakat.create') }}" class="btn btn-light text-primary fw-bold shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Masyarakat
        </a>
    </div>


    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <small class="text-muted fw-semibold">Semua Masyarakat</small>
                    <h3 class="fw-bold mb-0 text-dark">{{ $jumlahSemua }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <small class="text-muted fw-semibold">Menunggu</small>
                    <h3 class="fw-bold mb-0 text-warning">{{ $jumlahPending }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <small class="text-muted fw-semibold">Disetujui</small>
                    <h3 class="fw-bold mb-0 text-success">{{ $jumlahDisetujui }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <small class="text-muted fw-semibold">Ditolak</small>
                    <h3 class="fw-bold mb-0 text-danger">{{ $jumlahDitolak }}</h3>
                </div>
            </div>
        </div>
    </div>


    {{-- DATA TABLE CARD --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">

        <div class="card-header bg-white py-3 px-4 border-bottom">
            <form method="GET" action="{{ route('petugas.masyarakat.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text"
                                name="search"
                                class="form-control border-start-0 ps-0"
                                placeholder="Cari nama, email, atau nomor HP..."
                                value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-navy w-100">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('petugas.masyarakat.index') }}" class="btn btn-light border w-100 text-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>


        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-navy text-white">
                        <tr>
                            <th width="60" class="py-3 ps-3 rounded-start">#</th>
                            <th class="py-3">Masyarakat</th>
                            <th class="py-3">No. HP</th>
                            <th class="py-3">Alamat</th>
                            <th class="py-3">Status</th>
                            <th width="280" class="py-3 text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($masyarakat as $item)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $loop->iteration + ($masyarakat->currentPage() - 1) * $masyarakat->perPage() }}
                                </td>

                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                    <small class="text-muted">{{ $item->email }}</small>
                                </td>

                                <td>{{ $item->no_hp ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->alamat ?? '-', 40) }}</td>

                                <td>
                                    @if($item->status === 'pending')
                                        <span class="badge bg-warning text-dark px-2 py-1">
                                            <i class="bi bi-hourglass-split me-1"></i> Pending
                                        </span>
                                    @elseif($item->status === 'disetujui')
                                        <span class="badge bg-success px-2 py-1">
                                            <i class="bi bi-check-circle me-1"></i> Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-danger px-2 py-1">
                                            <i class="bi bi-x-circle me-1"></i> Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-1">

                                        @if($item->status === 'pending')
                                            <form method="POST" action="{{ route('petugas.masyarakat.setujui', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success text-white" title="Setujui">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('petugas.masyarakat.tolak', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Tolak">
                                                    <i class="bi bi-x-lg"></i> Tolak
                                                </button>
                                            </form>

                                        @elseif($item->status === 'disetujui')
                                            <form method="POST" action="{{ route('petugas.masyarakat.tolak', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Ubah menjadi Ditolak">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            </form>

                                        @else
                                            <form method="POST" action="{{ route('petugas.masyarakat.setujui', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Ubah menjadi Disetujui">
                                                    <i class="bi bi-check-circle"></i> Setujui
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('petugas.masyarakat.edit', $item->id) }}" class="btn btn-sm btn-warning text-dark" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form method="POST" action="{{ route('petugas.masyarakat.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data masyarakat ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                    Tidak ada data masyarakat yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        @if($masyarakat->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $masyarakat->links() }}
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

    .masyarakat-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .masyarakat-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .masyarakat-header-subtitle {
        margin-top: 4px;
        font-size: 13px;
        opacity: .88;
    }

    .table-navy {
        background-color: var(--navy-dark) !important;
        color: #ffffff !important;
    }

    .table-navy th {
        background-color: var(--navy-dark) !important;
        color: #ffffff !important;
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
</style>
@endsection