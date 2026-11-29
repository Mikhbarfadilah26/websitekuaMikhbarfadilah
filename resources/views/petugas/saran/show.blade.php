@extends('layouts.apppetugas')

@section('title', 'Detail Saran & Pengaduan')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Detail Saran dan Pengaduan</h3>
            <p class="text-muted mb-0">Informasi pesan dan tanggapan dari masyarakat.</p>
        </div>

        <a href="{{ route('petugas.saran.index') }}" class="btn btn-light border text-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-4">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- INFORMASI PENGIRIM --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-person-circle me-2"></i> Informasi Pengirim
                    </h5>
                </div>
                <div class="card-body px-4">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Nama Pengirim</small>
                        <div class="fw-semibold text-dark">{{ $saran->user->nama ?? $saran->user->name ?? 'Pengguna' }}</div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Email</small>
                        <div class="text-dark">{{ $saran->user->email ?? '-' }}</div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Nomor HP</small>
                        <div class="text-dark">{{ $saran->user->no_hp ?? '-' }}</div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Tanggal Pengiriman</small>
                        <div class="text-dark">{{ $saran->created_at->format('d F Y, H:i') }}</div>
                    </div>
                    <hr>
                    <div>
                        <small class="text-muted d-block mb-2">Status Pesan</small>
                        @if($saran->status === 'baru')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Baru</span>
                        @elseif($saran->status === 'dibaca')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Dibaca</span>
                        @elseif($saran->status === 'dibalas')
                            <span class="badge bg-success px-3 py-2 rounded-pill">Dibalas</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill">{{ ucfirst($saran->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ISI PESAN DAN BALASAN --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-envelope-paper me-2"></i> Isi Pesan / Pertanyaan
                    </h5>
                </div>
                <div class="card-body px-4">
                    <div class="p-3 bg-light rounded-3 text-secondary" style="line-height: 1.6;">
                        {{ $saran->isi_saran ?? $saran->pesan ?? '-' }}
                    </div>
                </div>
            </div>

            @if($saran->tanggapan)
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-success">
                            <i class="bi bi-reply-all me-2"></i> Tanggapan / Balasan Petugas
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="p-3 bg-light rounded-3 text-secondary border-start border-success border-4" style="line-height: 1.6;">
                            {{ $saran->tanggapan }}
                        </div>
                    </div>
                </div>
            @endif

            {{-- FORM BALASAN --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> {{ $saran->tanggapan ? 'Ubah Balasan' : 'Kirim Balasan' }}
                    </h5>
                    <small class="text-muted">Tulis tanggapan atau solusi untuk saran / pertanyaan ini.</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('petugas.saran.balas', $saran->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <textarea name="tanggapan" class="form-control" rows="4" placeholder="Tulis tanggapan di sini..." required>{{ old('tanggapan', $saran->tanggapan) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-navy px-4">
                            <i class="bi bi-send-fill me-1"></i> Kirim Tanggapan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-navy {
        background-color: #1e3a8a;
        color: #fff;
        border: none;
    }
    .btn-navy:hover {
        background-color: #0f172a;
        color: #fff;
    }
</style>
@endsection