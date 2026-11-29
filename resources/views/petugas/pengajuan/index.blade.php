@extends('layouts.apppetugas')

@section('title', 'Kelola Pengajuan Masyarakat | Petugas KUA')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="pengajuan-header shadow-sm mb-4">
        <div>
            <div class="pengajuan-header-title">
                <i class="bi bi-card-checklist me-2"></i>
                Kelola Pengajuan Masyarakat
            </div>
            <div class="pengajuan-header-subtitle">
                Daftar permohonan layanan yang masuk dari masyarakat dan perlu diproses.
            </div>
        </div>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom border-light d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-dark m-0">
                <i class="bi bi-table me-2 text-primary"></i> Data Permohonan
            </h5>

            <!-- Form Pencarian -->
            <form action="{{ route('petugas.pengajuan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari pemohon..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-navy px-3">Cari</button>
            </form>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="table-navy text-white">
                        <tr>
                            <th class="py-3 ps-3 rounded-start">No</th>
                            <th class="py-3">Pemohon</th>
                            <th class="py-3">Jenis Layanan / Keterangan</th>
                            <th class="py-3">Tanggal Pengajuan</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 pe-3 text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarPengajuan as $index => $item)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $daftarPengajuan->firstItem() + $index }}</td>
                                <td>
                                    <strong class="text-dark">{{ $item->user->nama ?? 'Masyarakat' }}</strong><br>
                                    <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                                </td>
                                <td>
                                    <strong class="text-primary">{{ $item->jenis_layanan ?? $item->layanan->judul ?? 'Permohonan Layanan' }}</strong><br>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->status === 'disetujui')
                                        <span class="badge bg-info text-dark px-2 py-1">Disetujui</span>
                                    @elseif($item->status === 'selesai')
                                        <span class="badge bg-success px-2 py-1">Selesai</span>
                                    @elseif($item->status === 'ditolak')
                                        <span class="badge bg-danger px-2 py-1">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    <button class="btn btn-sm btn-navy px-3 py-1" data-bs-toggle="modal" data-bs-target="#statusModal{{ $item->id }}">
                                        <i class="bi bi-pencil-square me-1"></i> Proses
                                    </button>

                                    <form action="{{ route('petugas.pengajuan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger px-2 py-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Update Status -->
                            <div class="modal fade" id="statusModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <form action="{{ route('petugas.pengajuan.status', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-header bg-navy text-white">
                                                <h5 class="modal-title fw-bold fs-6">
                                                    <i class="bi bi-gear-fill me-1"></i> Proses Pengajuan
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="p-3 bg-light rounded-3 mb-3 border">
                                                    <small class="text-muted d-block mb-1">Nama Pemohon:</small>
                                                    <strong class="text-dark">{{ $item->user->nama ?? 'Masyarakat' }}</strong>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-dark">Ubah Status Pengajuan</label>
                                                    <select name="status" class="form-select border-navy-subtle" required>
                                                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="disetujui" {{ $item->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                                        <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="ditolak" {{ $item->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light px-4 py-3">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-sm btn-navy px-4">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder2-open display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada data pengajuan dari masyarakat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                {{ $daftarPengajuan->links() }}
            </div>
        </div>
    </div>
</div>

{{-- STYLE NAVY THEME --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
        --navy-soft: #eff6ff;
        --navy-border: #cbd5e1;
    }

    .pengajuan-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
    }

    .pengajuan-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .pengajuan-header-subtitle {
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
        letter-spacing: 0.3px;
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