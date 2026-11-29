
@extends('layouts.appadmin')

@section('title', 'Kelola Pengajuan Masyarakat | Admin KUA')

@section('content')

<style>
    .pengajuan-page {
        padding: 25px 0;
    }

    .pengajuan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .pengajuan-header h3 {
        font-weight: 800;
        color: #285f43;
        margin: 0;
    }

    .pengajuan-header p {
        color: #83918a;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .pengajuan-card {
        background: #fff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 25px rgba(0,0,0,.055);
        overflow: hidden;
    }

    .pengajuan-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf1ee;
    }

    .pengajuan-card-header h5 {
        color: #285f43;
        font-weight: 750;
        margin: 0;
    }

    .pengajuan-card-header small {
        color: #89958e;
    }

    .pengajuan-table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .pengajuan-table thead th {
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

    .pengajuan-table tbody td {
        padding: 16px;
        border-color: #f0f2f0;
        vertical-align: middle;
        font-size: 13px;
    }

    .pengajuan-table tbody tr:hover {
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

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
    }

    .status-pending {
        background: #fff3cd;
        color: #946c00;
    }

    .status-disetujui {
        background: #d9f2e1;
        color: #237442;
    }

    .status-selesai {
        background: #dcecfb;
        color: #24639b;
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
        .pengajuan-page {
            padding: 15px 0;
        }

        .pengajuan-card-header {
            padding: 17px;
        }

        .pengajuan-header h3 {
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid pengajuan-page">

    {{-- HEADER --}}
    <div class="pengajuan-header">
        <div>
            <h3>
                <i class="bi bi-clipboard-check me-2"></i>
                Kelola Pengajuan Masyarakat
            </h3>
            <p>Kelola, periksa, dan perbarui status permohonan layanan KUA.</p>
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

    {{-- TABEL PENGAJUAN --}}
    <div class="pengajuan-card">

        <div class="pengajuan-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5>
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Pengajuan
                </h5>
                <small>Data permohonan yang dikirim oleh masyarakat.</small>
            </div>

            <span class="badge rounded-pill text-bg-light border px-3 py-2">
                Total: {{ $daftarPengajuan->total() }} Pengajuan
            </span>
        </div>

        <div class="table-responsive">

            <table class="table pengajuan-table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pemohon</th>
                        <th>Jenis Layanan / Keterangan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($daftarPengajuan as $index => $item)

                        @php
                            $status = strtolower($item->status ?? 'pending');

                            $statusClass = match($status) {
                                'disetujui' => 'status-disetujui',
                                'selesai' => 'status-selesai',
                                'ditolak' => 'status-ditolak',
                                default => 'status-pending',
                            };
                        @endphp

                        <tr>

                            {{-- NOMOR --}}
                            <td class="fw-bold text-muted">
                                {{ $daftarPengajuan->firstItem() + $index }}
                            </td>

                            {{-- DATA MASYARAKAT --}}
                            <td>
                                <div class="pemohon-name">
                                    <i class="bi bi-person-circle me-1 text-success"></i>
                                    {{ $item->masyarakat->nama ?? 'Masyarakat' }}
                                </div>

                                <div class="pemohon-email">
                                    {{ $item->masyarakat->email ?? '-' }}
                                </div>
                            </td>

                            {{-- JENIS LAYANAN --}}
                            <td>
                                <div class="layanan-name">
                                    {{ $item->jenis_layanan ?? $item->layanan->judul ?? $item->layanan->nama_layanan ?? 'Permohonan Layanan' }}
                                </div>

                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 60) }}
                                </small>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="fw-semibold text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    @if($status === 'disetujui')
                                        <i class="bi bi-check-circle me-1"></i>
                                    @elseif($status === 'selesai')
                                        <i class="bi bi-check2-all me-1"></i>
                                    @elseif($status === 'ditolak')
                                        <i class="bi bi-x-circle me-1"></i>
                                    @else
                                        <i class="bi bi-clock me-1"></i>
                                    @endif

                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            {{-- AKSI --}}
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
                                    action="{{ route('admin.pengajuan.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">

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
                            <td colspan="6" class="text-center empty-data">
                                <i class="bi bi-inbox"></i>
                                <h6 class="fw-bold text-secondary">Belum Ada Pengajuan</h6>
                                <small>Belum ada masyarakat yang mengirimkan permohonan layanan.</small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($daftarPengajuan->hasPages())
            <div class="p-3 border-top">
                {{ $daftarPengajuan->links() }}
            </div>
        @endif

    </div>

</div>


{{-- MODAL PROSES PENGAJUAN --}}
@foreach($daftarPengajuan as $item)

    <div
        class="modal fade"
        id="statusModal{{ $item->id }}"
        tabindex="-1"
        aria-labelledby="statusModalLabel{{ $item->id }}"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form
                    action="{{ route('admin.pengajuan.status', $item->id) }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    {{-- HEADER MODAL --}}
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="statusModalLabel{{ $item->id }}">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Proses Pengajuan
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    {{-- BODY MODAL --}}
                    <div class="modal-body">

                        {{-- INFORMASI PEMOHON --}}
                        <div class="info-pemohon mb-4">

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
                                {{ $item->jenis_layanan ?? $item->layanan->judul ?? $item->layanan->nama_layanan ?? 'Permohonan Layanan' }}
                            </strong>

                        </div>

                        {{-- PILIH STATUS --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Status Pengajuan
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="pending"
                                    {{ $item->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="disetujui"
                                    {{ $item->status == 'disetujui' ? 'selected' : '' }}>
                                    Disetujui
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
