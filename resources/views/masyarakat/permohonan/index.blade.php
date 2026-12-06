
@extends('layouts.appmasyarakat')

@section('title', 'Permohonan Layanan')

@section('content')

<style>
.pmh-page {
    padding: 8px 0 30px;
    color: #243247;
}

.pmh-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.pmh-heading h4 {
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 5px;
}

.pmh-heading p {
    color: #8491a5;
    font-size: 13px;
    margin: 0;
}

.pmh-card {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 13px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    overflow: hidden;
}

.pmh-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid #edf0f5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.pmh-card-header h5 {
    font-size: 15px;
    font-weight: 750;
    margin: 0;
}

.pmh-card-body {
    padding: 20px;
}

.pmh-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    background: #1677ee;
    color: #fff;
    text-decoration: none;
    border: 0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
}

.pmh-btn-primary:hover {
    background: #095fce;
    color: #fff;
    transform: translateY(-1px);
}

.pmh-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 820px;
}

.pmh-table th {
    background: #f7f9fc;
    color: #64748b;
    font-size: 11px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 14px 12px;
    border-bottom: 1px solid #e8edf3;
    white-space: nowrap;
}

.pmh-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f5;
    font-size: 12px;
    color: #475569;
    vertical-align: top;
}

.pmh-table tr:last-child td {
    border-bottom: 0;
}

.pmh-table tbody tr:hover {
    background: #fafcff;
}

.pmh-number {
    font-weight: 750;
    color: #1677ee;
    white-space: nowrap;
}

.pmh-date {
    white-space: nowrap;
}

.pmh-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.status-diajukan {
    background: #fff4d8;
    color: #a66b00;
}

.status-diproses {
    background: #e5efff;
    color: #1761bf;
}

.status-selesai {
    background: #dcfce7;
    color: #16834c;
}

.status-ditolak {
    background: #fee2e2;
    color: #dc3545;
}

.status-default {
    background: #f1f5f9;
    color: #64748b;
}

/* Tombol Persyaratan */
.btn-syarat-toggle {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 600;
    color: #1677ee;
    background: #eef5ff;
    border: 1px solid #d5e6ff;
    border-radius: 6px;
    cursor: pointer;
    transition: .2s;
}

.btn-syarat-toggle:hover {
    background: #dcebff;
}

.syarat-box {
    margin-top: 8px;
    padding: 10px 12px;
    background: #f8fafc;
    border-left: 3px solid #1677ee;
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

/* Informasi Antar Berkas */
.info-antar-berkas {
    margin-top: 7px;
    padding: 6px 9px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 6px;
    color: #92400e;
    font-size: 11px;
    line-height: 1.4;
    max-width: 240px;
}

.pmh-action {
    display: flex;
    align-items: center;
    gap: 6px;
}

.pmh-action a,
.pmh-action button {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.pmh-action a:hover,
.pmh-action button:hover {
    transform: translateY(-2px);
}

.pmh-edit {
    background: #e8f1ff;
    color: #1677ee;
}

.pmh-delete {
    background: #fff0f0;
    color: #dc3545;
}

.pmh-empty {
    text-align: center;
    padding: 45px 15px;
}

.pmh-empty i {
    font-size: 43px;
    color: #b6c8df;
}

.pmh-empty h6 {
    font-weight: 750;
    margin: 13px 0 6px;
}

.pmh-empty p {
    font-size: 12px;
    color: #8491a5;
}

.pmh-pagination {
    padding: 15px 20px;
    border-top: 1px solid #edf0f5;
}

@media(max-width: 600px) {
    .pmh-heading h4 {
        font-size: 19px;
    }

    .pmh-card-body {
        padding: 12px;
    }
}
</style>

<div class="pmh-page">

    {{-- JUDUL HALAMAN --}}
    <div class="pmh-heading">

        <div>
            <h4>
                <i class="bi bi-file-earmark-text text-primary"></i>
                Permohonan Layanan
            </h4>

            <p>
                Kelola permohonan layanan KUA Karang Baru Anda.
            </p>
        </div>

        <a href="{{ route('masyarakat.permohonan.create') }}"
           class="pmh-btn-primary">

            <i class="bi bi-plus-lg"></i>
            Buat Permohonan

        </a>

    </div>

    {{-- PESAN SUKSES UPDATE DAN HAPUS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">

            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show small">

            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    {{-- DAFTAR PERMOHONAN --}}
    <div class="pmh-card">

        <div class="pmh-card-header">

            <h5>
                <i class="bi bi-list-check text-primary me-2"></i>
                Daftar Permohonan Aktif
            </h5>

            <span class="text-secondary small">
                {{ $permohonan->total() }} permohonan
            </span>

        </div>

        @if($permohonan->count())

            <div class="table-responsive">

                <table class="pmh-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Permohonan</th>
                            <th>Jenis Layanan & Persyaratan</th>
                            <th>Tanggal</th>
                            <th>Status & Informasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($permohonan as $item)

                            @php
                                $tanggal = $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')
                                    : '-';

                                $status = strtolower($item->status ?? '');

                                $statusClass = in_array($status, [
                                    'diajukan',
                                    'diproses',
                                    'selesai',
                                    'ditolak'
                                ]) ? 'status-' . $status : 'status-default';

                                $daftarSyarat = $item->layanan->persyaratan ?? collect();
                            @endphp

                            <tr>

                                <td>
                                    {{ $loop->iteration + $permohonan->firstItem() - 1 }}
                                </td>

                                <td>
                                    <span class="pmh-number">
                                        {{ $item->nomor_permohonan ?? '-' }}
                                    </span>
                                </td>

                                <td>

                                    <div class="fw-semibold text-dark">
                                        {{ $item->layanan->judul ?? 'Layanan tidak tersedia' }}
                                    </div>

                                    <button type="button"
                                            class="btn-syarat-toggle"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#syarat-{{ $item->id }}"
                                            aria-expanded="false"
                                            aria-controls="syarat-{{ $item->id }}">

                                        <i class="bi bi-card-checklist"></i>
                                        Lihat Persyaratan
                                        <i class="bi bi-chevron-down ms-1"></i>

                                    </button>

                                    <div class="collapse" id="syarat-{{ $item->id }}">

                                        <div class="syarat-box">

                                            <strong class="d-block mb-1 text-primary">
                                                Dokumen yang harus disiapkan:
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
                                    <span class="pmh-date">
                                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                                        {{ $tanggal }}
                                    </span>
                                </td>

                                <td>

                                    <span class="pmh-status {{ $statusClass }}">
                                        {{ ucfirst($status ?: 'Belum ada status') }}
                                    </span>

                                    @if(!in_array($status, ['selesai', 'ditolak']))

                                        <div class="info-antar-berkas">

                                            <i class="bi bi-info-circle-fill me-1 text-warning"></i>

                                            Silakan antar berkas persyaratan fisik ke kantor
                                            <strong>KUA Karang Baru</strong>
                                            untuk proses verifikasi.

                                        </div>

                                    @endif

                                </td>

                                <td>

                                    <div class="pmh-action">

                                        @if($item->status === 'diajukan')

                                            <a href="{{ route('masyarakat.permohonan.edit', $item->id) }}"
                                               class="pmh-edit"
                                               title="Edit Permohonan">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                            <form action="{{ route('masyarakat.permohonan.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin membatalkan permohonan ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="pmh-delete"
                                                        title="Batalkan Permohonan">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        @elseif($item->status === 'diproses')

                                            <span class="text-primary small">
                                                <i class="bi bi-hourglass-split me-1"></i>
                                                Sedang diproses
                                            </span>

                                        @else

                                            <span class="text-muted small">
                                                Tidak ada aksi
                                            </span>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pmh-pagination">
                {{ $permohonan->links() }}
            </div>

        @else

            <div class="pmh-empty">

                <i class="bi bi-folder2-open"></i>

                <h6>Belum Ada Permohonan</h6>

                <p>
                    Anda belum memiliki permohonan layanan aktif.
                </p>

                <a href="{{ route('masyarakat.permohonan.create') }}"
                   class="pmh-btn-primary">

                    <i class="bi bi-plus-lg"></i>
                    Buat Permohonan Sekarang

                </a>

            </div>

        @endif

    </div>

</div>

@endsection

{{-- POPUP BERHASIL MEMBUAT PERMOHONAN --}}
@if(session('success_permohonan'))

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Permohonan Berhasil Dibuat!',
                    html: `
                        <p>Anda berhasil membuat permohonan layanan.</p>

                        <div style="
                            background:#fff8e7;
                            border:1px solid #f5d58a;
                            border-radius:8px;
                            padding:12px;
                            margin-top:12px;
                            text-align:left;
                            color:#79520b;
                            font-size:14px;
                        ">
                            <i class="bi bi-info-circle-fill"></i>
                            <strong>Informasi Penting</strong>
                            <br><br>
                            Silakan antar berkas persyaratan ke Kantor
                            <strong>KUA Karang Baru</strong>
                            dalam jangka waktu <strong>3 hari</strong>.
                        </div>

                        <p style="
                            margin-top:12px;
                            font-size:13px;
                            color:#64748b;
                        ">
                            Nomor permohonan:
                            <strong>{{ session('success_permohonan') }}</strong>
                        </p>
                    `,
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#198754',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                });

            });
        </script>
    @endpush

@endif
