
@extends('layouts.apppetugas')

@section('title', 'Kelola Permohonan Masyarakat | Petugas KUA')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="permohonan-header shadow-sm mb-4">
        <div>
            <div class="permohonan-header-title">
                <i class="bi bi-card-checklist me-2"></i>
                Kelola Permohonan Masyarakat
            </div>
            <div class="permohonan-header-subtitle">
                Daftar permohonan layanan masyarakat yang masuk dan perlu diproses oleh petugas KUA.
            </div>
        </div>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">

        {{-- CARD HEADER --}}
        <div class="card-header bg-white py-3 px-4 border-bottom border-light">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <h5 class="fw-bold text-dark m-0">
                    <i class="bi bi-table me-2 text-primary"></i>
                    Data Permohonan
                </h5>

                {{-- PENCARIAN --}}
                <form action="{{ route('petugas.permohonan.index') }}"
                      method="GET"
                      class="d-flex gap-2 flex-wrap">

                    <input
                        type="text"
                        name="search"
                        class="form-control form-control-sm"
                        placeholder="Cari nama, email, nomor..."
                        value="{{ request('search') }}"
                    >

                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>
                            Diajukan
                        </option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>

                    <button type="submit" class="btn btn-sm btn-navy px-3">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    @if(request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('petugas.permohonan.index') }}"
                           class="btn btn-sm btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </form>

            </div>
        </div>

        {{-- CARD BODY --}}
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table align-middle table-hover">

                    <thead class="table-navy text-white">
                        <tr>
                            <th class="py-3 ps-3">No</th>
                            <th class="py-3">Nomor Permohonan</th>
                            <th class="py-3">Pemohon</th>
                            <th class="py-3">Jenis Layanan</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 pe-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($daftarPermohonan as $index => $item)

                            <tr>
                                {{-- NOMOR --}}
                                <td class="ps-3 fw-semibold">
                                    {{ $daftarPermohonan->firstItem() + $index }}
                                </td>

                                {{-- NOMOR PERMOHONAN --}}
                                <td>
                                    <span class="badge bg-light text-primary border px-2 py-2">
                                        {{ $item->nomor_permohonan ?? '-' }}
                                    </span>
                                </td>

                                {{-- DATA MASYARAKAT --}}
                                <td>
                                    <strong class="text-dark">
                                        {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $item->masyarakat->email ?? '-' }}
                                    </small>
                                </td>

                                {{-- LAYANAN --}}
                                <td>
                                    <strong class="text-primary">
                                        {{ $item->layanan->judul ?? 'Layanan tidak tersedia' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 45) }}
                                    </small>
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : '-' }}
                                    </span>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($item->status === 'diajukan')
                                        <span class="badge bg-warning text-dark px-2 py-2">
                                            Diajukan
                                        </span>
                                    @elseif($item->status === 'diproses')
                                        <span class="badge bg-info text-dark px-2 py-2">
                                            Diproses
                                        </span>
                                    @elseif($item->status === 'selesai')
                                        <span class="badge bg-success px-2 py-2">
                                            Selesai
                                        </span>
                                    @elseif($item->status === 'ditolak')
                                        <span class="badge bg-danger px-2 py-2">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="badge bg-secondary px-2 py-2">
                                            {{ ucfirst($item->status ?? 'Tidak diketahui') }}
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-1">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-navy px-3 py-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#statusModal{{ $item->id }}"
                                        >
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Proses
                                        </button>

                                        <form
                                            action="{{ route('petugas.permohonan.destroy', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus permohonan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger px-2 py-1">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                            {{-- MODAL UPDATE STATUS --}}
                            <div class="modal fade"
                                 id="statusModal{{ $item->id }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">

                                        <form
                                            action="{{ route('petugas.permohonan.status', $item->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <div class="modal-header bg-navy text-white">
                                                <h5 class="modal-title fw-bold fs-6">
                                                    <i class="bi bi-gear-fill me-1"></i>
                                                    Proses Permohonan
                                                </h5>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body p-4">

                                                {{-- IDENTITAS PEMOHON --}}
                                                <div class="p-3 bg-light rounded-3 mb-3 border">
                                                    <small class="text-muted d-block mb-1">
                                                        Nama Pemohon:
                                                    </small>

                                                    <strong class="text-dark">
                                                        {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                                    </strong>

                                                    <hr class="my-2">

                                                    <small class="text-muted d-block mb-1">
                                                        Nomor Permohonan:
                                                    </small>

                                                    <strong class="text-primary">
                                                        {{ $item->nomor_permohonan ?? '-' }}
                                                    </strong>

                                                    <hr class="my-2">

                                                    <small class="text-muted d-block mb-1">
                                                        Jenis Layanan:
                                                    </small>

                                                    <strong class="text-dark">
                                                        {{ $item->layanan->judul ?? '-' }}
                                                    </strong>
                                                </div>

                                                {{-- KETERANGAN --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Keterangan Pemohon
                                                    </label>

                                                    <textarea
                                                        class="form-control bg-light"
                                                        rows="3"
                                                        readonly
                                                    >{{ $item->keterangan ?? '-' }}</textarea>
                                                </div>

                                                {{-- DAFTAR PERSYARATAN --}}
                                                @if($item->layanan && $item->layanan->persyaratan->count())
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">
                                                            Persyaratan Layanan
                                                        </label>

                                                        <div class="border rounded-3 p-3 bg-light">
                                                            <ul class="mb-0 ps-3">
                                                                @foreach($item->layanan->persyaratan as $persyaratan)
                                                                    <li class="mb-1">
                                                                        {{ $persyaratan->nama_persyaratan }}
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- UBAH STATUS --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-dark">
                                                        Ubah Status Permohonan
                                                    </label>

                                                    <select
                                                        name="status"
                                                        class="form-select"
                                                        required
                                                    >
                                                        <option value="diajukan"
                                                            {{ $item->status == 'diajukan' ? 'selected' : '' }}>
                                                            Diajukan
                                                        </option>

                                                        <option value="diproses"
                                                            {{ $item->status == 'diproses' ? 'selected' : '' }}>
                                                            Diproses
                                                        </option>

                                                        <option value="selesai"
                                                            {{ $item->status == 'selesai' ? 'selected' : '' }}>
                                                            Selesai
                                                        </option>

                                                        <option value="ditolak"
                                                            {{ $item->status == 'ditolak' ? 'selected' : '' }}>
                                                            Ditolak
                                                        </option>
                                                    </select>
                                                </div>

                                                {{-- CATATAN PETUGAS --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Catatan Petugas
                                                    </label>

                                                    <textarea
                                                        name="catatan_admin"
                                                        class="form-control"
                                                        rows="3"
                                                        maxlength="1000"
                                                        placeholder="Masukkan catatan jika diperlukan..."
                                                    >{{ $item->catatan_admin }}</textarea>

                                                    <small class="text-muted">
                                                        Maksimal 1000 karakter.
                                                    </small>
                                                </div>

                                            </div>

                                            <div class="modal-footer bg-light px-4 py-3">
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-secondary"
                                                    data-bs-dismiss="modal"
                                                >
                                                    Tutup
                                                </button>

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-navy px-4"
                                                >
                                                    <i class="bi bi-save me-1"></i>
                                                    Simpan Perubahan
                                                </button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder2-open display-6 d-block mb-2 text-secondary"></i>
                                    <strong>Belum ada permohonan masyarakat.</strong>
                                    <br>
                                    <small>Data permohonan yang masuk akan ditampilkan di sini.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-4 d-flex justify-content-end">
                {{ $daftarPermohonan->links() }}
            </div>

        </div>
    </div>
</div>

{{-- STYLE --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
        --navy-soft: #eff6ff;
        --navy-border: #cbd5e1;
    }

    .permohonan-header {
        background: linear-gradient(
            135deg,
            #0f172a 0%,
            #1e3a8a 55%,
            #3b82f6 100%
        );
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
    }

    .permohonan-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .permohonan-header-subtitle {
        margin-top: 4px;
        font-size: 13px;
        opacity: .88;
    }

    .table-navy th {
        background-color: var(--navy-dark) !important;
        color: #fff !important;
        border-color: #334155 !important;
        font-weight: 600;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .bg-navy {
        background-color: var(--navy-dark) !important;
    }

    .btn-navy {
        background-color: var(--navy-primary);
        color: #fff;
        border: none;
        transition: .2s ease;
    }

    .btn-navy:hover {
        background-color: var(--navy-dark);
        color: #fff;
    }

    .table td {
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .permohonan-header {
            padding: 18px;
        }

        .permohonan-header-title {
            font-size: 18px;
        }

        .card-header form {
            width: 100%;
        }

        .card-header form input {
            min-width: 150px;
            flex: 1;
        }
    }
</style>
@endsection
