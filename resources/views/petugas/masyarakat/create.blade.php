@extends('layouts.apppetugas')

@section('title', 'Tambah Masyarakat')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-plus-fill me-2"></i> Tambah Masyarakat</h5>
        </div>

        <form action="{{ route('petugas.masyarakat.store') }}" method="POST">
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
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <div class="form-control bg-light">
                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Disetujui</span>
                            <small class="text-muted ms-2">Otomatis disetujui oleh petugas</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="4">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white d-flex justify-content-between px-4 py-3 border-top">
                <a href="{{ route('petugas.masyarakat.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-1"></i> Simpan Masyarakat</button>
            </div>
        </form>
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