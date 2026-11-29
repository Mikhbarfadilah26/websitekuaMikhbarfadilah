@extends('layouts.appadmin')

@section('title', 'Tambah Pengguna Internal')

@section('content')
<div class="container-fluid py-3 admin-crud">
    <a href="{{ route('admin.admin.index') }}" class="text-success text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke Kelola Pengguna
    </a>

    <h3 class="page-title mt-3">Tambah Pengguna (Admin / Petugas)</h3>
    <p class="text-muted">Buat akun administrator atau petugas baru.</p>

    <div class="table-card mt-4">
        <form action="{{ route('admin.admin.store') }}" method="POST">
            @csrf
            @include('admin.admin.form')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.admin.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-green">
                    <i class="bi bi-save me-1"></i> Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection