@extends('layouts.apppetugas')

@section('title', 'Edit Layanan')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- HEADER --}}
    <div class="layanan-header shadow-sm mb-4">
        <div>
            <div class="layanan-header-title">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Layanan
            </div>
            <div class="layanan-header-subtitle">
                Perbarui informasi data layanan KUA Karang Baru.
            </div>
        </div>
    </div>

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-grid-fill me-2 text-primary"></i> Form Edit Layanan
            </h5>
        </div>

        <form action="{{ route('petugas.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body p-4">

                {{-- JUDUL LAYANAN --}}
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold text-dark">Judul Layanan</label>
                    <input type="text"
                           class="form-control @error('judul') is-invalid @enderror"
                           id="judul"
                           name="judul"
                           value="{{ old('judul', $layanan->judul) }}"
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- GAMBAR LAYANAN --}}
                <div class="mb-3">
                    <label for="gambar" class="form-label fw-semibold text-dark">Ganti Gambar Layanan (Opsional)</label>
                    <input type="file"
                           class="form-control @error('gambar') is-invalid @enderror"
                           id="gambar"
                           name="gambar"
                           accept=".jpg,.jpeg,.png,.webp">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($layanan->gambar)
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                            <img src="{{ asset($layanan->gambar) }}" alt="Gambar Layanan" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                {{-- ISI / DESKRIPSI --}}
                <div class="mb-3">
                    <label for="isi" class="form-label fw-semibold text-dark">Isi / Deskripsi</label>
                    <textarea class="form-control @error('isi') is-invalid @enderror"
                              id="isi"
                              name="isi"
                              rows="5"
                              required>{{ old('isi', $layanan->isi) }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="card-footer bg-white d-flex justify-content-between px-4 py-3 border-top">
                <a href="{{ route('petugas.layanan.index') }}" class="btn btn-light border text-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-navy px-4">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>

{{-- STYLE NAVY THEME --}}
<style>
    :root {
        --navy-dark: #0f172a;
        --navy-primary: #1e3a8a;
        --navy-medium: #3b82f6;
    }

    .layanan-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3b82f6 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #fff;
    }

    .layanan-header-title {
        font-size: 22px;
        font-weight: 700;
    }

    .layanan-header-subtitle {
        font-size: 13px;
        opacity: .88;
        margin-top: 4px;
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