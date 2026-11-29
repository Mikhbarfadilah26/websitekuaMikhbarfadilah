@extends('layouts.apppetugas')

@section('title', 'Tambah Layanan')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-plus-circle me-2"></i> Tambah Layanan</h5>
        </div>

        <form action="{{ route('petugas.layanan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Judul Layanan</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Gambar Layanan (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Isi / Deskripsi</label>
                        <textarea name="isi" class="form-control" rows="5" required>{{ old('isi') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white d-flex justify-content-between px-4 py-3 border-top">
                <a href="{{ route('petugas.layanan.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-1"></i> Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>

<style>
    .btn-navy { background-color: #1e3a8a; color: #fff; border: none; }
    .btn-navy:hover { background-color: #0f172a; color: #fff; }
</style>
@endsection