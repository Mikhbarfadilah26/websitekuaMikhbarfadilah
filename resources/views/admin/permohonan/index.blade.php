@extends('layouts.appadmin')

@section('title', 'Kelola Permohonan Layanan | Admin KUA')

@section('content')

<style>
    .permohonan-page {
        padding: 25px 0;
    }

    .permohonan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .permohonan-header h3 {
        font-weight: 800;
        color: #285f43;
        margin: 0;
    }

    .permohonan-header p {
        color: #83918a;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .permohonan-card {
        background: #fff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 25px rgba(0,0,0,.055);
        overflow: hidden;
    }

    .permohonan-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf1ee;
    }

    .permohonan-card-header h5 {
        color: #285f43;
        font-weight: 750;
        margin: 0;
    }

    .permohonan-card-header small {
        color: #89958e;
    }

    .permohonan-table {
        margin-bottom: 0;
        min-width: 950px;
    }

    .permohonan-table thead th {
        background: #f3f8f4;
        color: #41664f;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 750;
        padding: 16px;
        border: none;
        white-space: nowrap;
    }

    .permohonan-table tbody td {
        padding: 16px;
        border-color: #f0f2f0;
        vertical-align: top;
        font-size: 13px;
    }

    .permohonan-table tbody tr:hover {
        background: #f9fcfa;
    }

    .pemohon-name {
        font-weight: 750;
        color: #34483a;
    }

    .pemohon-email {
        color: #929c95;
        font-size: 12px;
    }

    .layanan-name {
        font-weight: 700;
        color: #365d43;
    }

    .nomor-permohonan {
        color: #367b59;
        font-weight: 750;
        font-size: 12px;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-diajukan {
        background: #fff3cd;
        color: #946c00;
    }

    .status-diproses {
        background: #dcecfb;
        color: #24639b;
    }

    .status-selesai {
        background: #d9f2e1;
        color: #237442;
    }

    .status-ditolak {
        background: #fce1e1;
        color: #b52e36;
    }

    .btn-proses {
        background: #367b59;
        border: none;
        color: white;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 650;
    }

    .btn-proses:hover {
        background: #285f43;
        color: white;
    }

    .btn-hapus {
        border-radius: 8px;
        padding: 7px 10px;
    }

    /* Styling Tombol & Box Buka Tutup Persyaratan */
    .btn-syarat-toggle {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 6px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        color: #285f43;
        background: #e8f5ec;
        border: 1px solid #c8e6cb;
        border-radius: 6px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-syarat-toggle:hover {
        background: #d4ebd7;
    }

    .syarat-box {
        margin-top: 8px;
        padding: 10px 12px;
        background: #f8faf9;
        border-left: 3px solid #367b59;
        border-radius: 6px;
        font-size: 11.5px;
        color: #334155;
    }

    .syarat-box ul {
        margin: 4px 0 0;
        padding-left: 16px;
    }

    .syarat-box li {
        margin-bottom: 3px;
    }

    /* Styling Info Antar Berkas */
    .info-antar-berkas {
        margin-top: 8px;
        padding: 6px 9px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 6px;
        color: #92400e;
        font-size: 11px;
        line-height: 1.4;
        max-width: 250px;
    }

    .modal-content {
        border: none;
        border-radius: 17px;
        overflow: hidden;
    }

    .modal-header {
        background: #367b59;
        color: white;
        padding: 18px 22px;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body {
        padding: 23px;
    }

    .modal-footer {
        border-top: 1px solid #edf1ee;
        padding: 15px 22px;
    }

    .info-pemohon {
        background: #f0f7f1;
        border: 1px solid #e0eee2;
        border-radius: 12px;
        padding: 15px;
    }

    .info-pemohon small {
        color: #7d9181;
    }

    .info-pemohon strong {
        color: #285f43;
    }

    .persyaratan-list {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .persyaratan-list li {
        margin-bottom: 5px;
        color: #52645a;
    }

    .empty-data {
        padding: 55px 20px !important;
        color: #89958e;
    }

    .empty-data i {
        font-size: 42px;
        color: #b9cdbd;
        display: block;
        margin-bottom: 12px;
    }

    @media(max-width: 768px) {
        .permohonan-page {
            padding: 15px 0;
        }

        .permohonan-card-header {
            padding: 17px;
        }

        .permohonan-header h3 {
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid permohonan-page">

    {{-- HEADER --}}
    <div class="permohonan-header">
        <div>
            <h3>
                <i class="bi bi-clipboard-check me-2"></i>
                Kelola Permohonan Masyarakat
            </h3>
            <p>
                Periksa permohonan layanan, persyaratan, dan perbarui status pelayanan KUA Karang Baru.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR PERMOHONAN --}}
    <div class="permohonan-card">

        <div class="permohonan-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5>
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Permohonan
                </h5>
                <small>Data permohonan layanan yang dikirim oleh masyarakat.</small>
            </div>

            <span class="badge rounded-pill text-bg-light border px-3 py-2">
                Total: {{ $daftarPermohonan->total() }} Permohonan
            </span>
        </div>

        <div class="table-responsive">

            <table class="table permohonan-table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Permohonan</th>
                        <th>Pemohon</th>
                        <th>Jenis Layanan & Persyaratan</th>
                        <th>Tanggal Permohonan</th>
                        <th>Status & Informasi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($daftarPermohonan as $index => $item)

                        @php
                            $status = strtolower($item->status ?? 'diajukan');

                            $statusClass = match($status) {
                                'diajukan' => 'status-diajukan',
                                'diproses' => 'status-diproses',
                                'selesai' => 'status-selesai',
                                'ditolak' => 'status-ditolak',
                                default => 'status-diajukan',
                            };

                            // Ambil daftar persyaratan dari relasi layanan
                            $daftarSyarat = $item->layanan->persyaratan ?? collect();
                        @endphp

                        <tr>

                            <td class="fw-bold text-muted">
                                {{ $daftarPermohonan->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="nomor-permohonan">
                                    {{ $item->nomor_permohonan ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="pemohon-name">
                                    <i class="bi bi-person-circle me-1 text-success"></i>
                                    {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                </div>

                                <div class="pemohon-email">
                                    {{ $item->masyarakat->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="layanan-name">
                                    {{ $item->layanan->judul ?? 'Layanan tidak tersedia' }}
                                </div>

                                <small class="text-muted d-block mb-1">
                                    {{ \Illuminate\Support\Str::limit($item->keterangan ?? 'Tidak ada keterangan', 55) }}
                                </small>

                                {{-- Tombol Buka/Tutup Persyaratan --}}
                                <button type="button"
                                        class="btn-syarat-toggle"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#syarat-admin-{{ $item->id }}"
                                        aria-expanded="false"
                                        aria-controls="syarat-admin-{{ $item->id }}">
                                    <i class="bi bi-card-checklist"></i>
                                    Lihat Persyaratan
                                    <i class="bi bi-chevron-down ms-1"></i>
                                </button>

                                {{-- Isi Persyaratan (Collapse) --}}
                                <div class="collapse" id="syarat-admin-{{ $item->id }}">
                                    <div class="syarat-box">
                                        <strong class="d-block mb-1 text-success">
                                            Dokumen yang disiapkan:
                                        </strong>

                                        @if($daftarSyarat->count())
                                            <ul>
                                                @foreach($daftarSyarat as $syarat)
                                                    <li>
                                                        {{ $syarat->nama_persyaratan ?? $syarat->judul ?? $syarat->keterangan ?? '-' }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted fst-italic">
                                                Belum ada rincian persyaratan untuk layanan ini.
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    @if($status === 'diajukan')
                                        <i class="bi bi-clock me-1"></i>
                                    @elseif($status === 'diproses')
                                        <i class="bi bi-arrow-repeat me-1"></i>
                                    @elseif($status === 'selesai')
                                        <i class="bi bi-check-circle me-1"></i>
                                    @elseif($status === 'ditolak')
                                        <i class="bi bi-x-circle me-1"></i>
                                    @endif

                                    {{ ucfirst($status) }}
                                </span>

                                {{-- Pesan otomatis jika status belum selesai (dan bukan ditolak) --}}
                                @if(!in_array($status, ['selesai', 'ditolak']))
                                    <div class="info-antar-berkas">
                                        <i class="bi bi-info-circle-fill me-1 text-warning"></i>
                                        Silakan ingatkan pemohon untuk mengantar berkas fisik ke kantor <strong>KUA Karang Baru</strong>.
                                    </div>
                                @endif
                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-proses btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#statusModal{{ $item->id }}">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Proses
                                </button>

                                <form
                                    action="{{ route('admin.permohonan.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus permohonan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm btn-hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center empty-data">
                                <i class="bi bi-inbox"></i>
                                <h6 class="fw-bold text-secondary">Belum Ada Permohonan</h6>
                                <small>Belum ada masyarakat yang mengirimkan permohonan layanan.</small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($daftarPermohonan->hasPages())
            <div class="p-3 border-top">
                {{ $daftarPermohonan->links() }}
            </div>
        @endif

    </div>

</div>


{{-- MODAL PROSES PERMOHONAN --}}
@foreach($daftarPermohonan as $item)

    <div
        class="modal fade"
        id="statusModal{{ $item->id }}"
        tabindex="-1"
        aria-labelledby="statusModalLabel{{ $item->id }}"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form
                    action="{{ route('admin.permohonan.status', $item->id) }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    {{-- HEADER MODAL --}}
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="statusModalLabel{{ $item->id }}">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Proses Permohonan
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    {{-- BODY MODAL --}}
                    <div class="modal-body">

                        <div class="info-pemohon mb-4">

                            <small class="d-block mb-1">Nomor Permohonan</small>
                            <strong>{{ $item->nomor_permohonan ?? '-' }}</strong>

                            <hr class="my-2">

                            <small class="d-block mb-1">Nama Pemohon</small>
                            <strong>
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                            </strong>

                            <hr class="my-2">

                            <small class="d-block mb-1">Email</small>
                            <span class="text-secondary">
                                {{ $item->masyarakat->email ?? '-' }}
                            </span>

                            <hr class="my-2">

                            <small class="d-block mb-1">Jenis Layanan</small>
                            <strong>
                                {{ $item->layanan->judul ?? 'Layanan tidak tersedia' }}
                            </strong>

                            <hr class="my-2">

                            <small class="d-block mb-1">Keterangan Masyarakat</small>
                            <span class="text-secondary">
                                {{ $item->keterangan ?? 'Tidak ada keterangan.' }}
                            </span>

                            <hr class="my-2">

                            <small class="d-block mb-2">Persyaratan yang Harus Dibawa</small>

                            @if($item->layanan && $item->layanan->persyaratan->count())
                                <ul class="persyaratan-list">
                                    @foreach($item->layanan->persyaratan as $persyaratan)
                                        <li>
                                            {{ $persyaratan->nama_persyaratan ?? $persyaratan->judul ?? '-' }}
                                            @if($persyaratan->keterangan)
                                                <small class="text-muted">
                                                    — {{ $persyaratan->keterangan }}
                                                </small>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">
                                    Belum ada persyaratan yang ditambahkan untuk layanan ini.
                                </span>
                            @endif

                        </div>

                        {{-- PILIH STATUS --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Status Permohonan
                            </label>

                            <select name="status" class="form-select" required>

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

                        {{-- CATATAN ADMIN --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Catatan Admin
                                <small class="text-muted">(Opsional)</small>
                            </label>

                            <textarea
                                name="catatan_admin"
                                class="form-control"
                                rows="3"
                                maxlength="1000"
                                placeholder="Masukkan catatan atau informasi untuk masyarakat...">{{ $item->catatan_admin ?? '' }}</textarea>

                        </div>

                    </div>

                    {{-- FOOTER MODAL --}}
                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                            Tutup
                        </button>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endforeach

@endsection