
@extends('layouts.apppetugas')

@section('title', 'Edit Berita')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-pencil-square me-2"></i>Edit Berita
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi berita KUA Karang Baru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Form Edit Berita</h6>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('petugas.berita.update', $berita->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Judul Berita
                    </label>

                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $berita->judul) }}"
                           required>

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Isi Berita
                    </label>

                    <textarea name="isi"
                              rows="8"
                              class="form-control @error('isi') is-invalid @enderror"
                              required>{{ old('isi', $berita->isi) }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Foto Berita Saat Ini
                    </label>

                    <div class="mb-3">
                        @if($berita->foto && file_exists(public_path($berita->foto)))
                            <img src="{{ asset($berita->foto) }}"
                                 alt="Foto Berita"
                                 style="max-width:250px;max-height:180px;object-fit:cover;border-radius:8px;">
                        @else
                            <p class="text-muted">Belum ada foto berita.</p>
                        @endif
                    </div>

                    <label class="form-label fw-semibold">
                        Ganti Foto Berita
                    </label>

                    <input type="file"
                           name="foto"
                           id="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                    </small>

                    @error('foto')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="mt-3">
                        <img id="previewFoto"
                             src="#"
                             alt="Preview Foto Baru"
                             style="display:none;max-width:250px;max-height:180px;object-fit:cover;border-radius:8px;">
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.berita.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewFoto');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>
@endpush
