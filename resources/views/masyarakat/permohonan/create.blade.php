
@extends('layouts.appmasyarakat')

@section('title', 'Buat Permohonan')

@section('content')

<style>
.form-pmh {
    max-width: 850px;
    margin: 0 auto;
    padding: 8px 0 30px;
}

.form-pmh-card {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(15,23,42,.04);
    overflow: hidden;
}

.form-pmh-header {
    padding: 21px 25px;
    border-bottom: 1px solid #edf0f5;
}

.form-pmh-header h4 {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 5px;
}

.form-pmh-header p {
    font-size: 12px;
    color: #8491a5;
    margin: 0;
}

.form-pmh-body {
    padding: 25px;
}

.form-pmh label {
    font-size: 13px;
    font-weight: 700;
    color: #344256;
    margin-bottom: 8px;
}

.form-pmh .form-control,
.form-pmh .form-select {
    min-height: 45px;
    border-color: #dfe6ef;
    border-radius: 8px;
    font-size: 13px;
    box-shadow: none;
}

.form-pmh textarea.form-control {
    min-height: 115px;
    resize: vertical;
}

.form-pmh .form-control:focus,
.form-pmh .form-select:focus {
    border-color: #367b59;
    box-shadow: 0 0 0 3px rgba(54,123,89,.09);
}

.form-pmh .form-text {
    font-size: 11px;
    color: #8491a5;
}

.persyaratan-box {
    display: none;
    background: #f7faf8;
    border: 1px solid #dceadf;
    border-radius: 10px;
    padding: 18px;
    margin-top: 15px;
}

.persyaratan-box h6 {
    font-size: 14px;
    font-weight: 800;
    color: #285f43;
    margin-bottom: 12px;
}

.persyaratan-list {
    padding-left: 20px;
    margin-bottom: 0;
}

.persyaratan-list li {
    font-size: 13px;
    color: #344256;
    padding: 4px 0;
}

.persyaratan-kosong {
    font-size: 12px;
    color: #8491a5;
    margin: 0;
}

.form-pmh-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.form-pmh-actions a,
.form-pmh-actions button {
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
}

@media(max-width: 575px) {
    .form-pmh-body {
        padding: 18px;
    }

    .form-pmh-header {
        padding: 18px;
    }
}
</style>

<div class="form-pmh">

    <div class="mb-3">
        <h4 class="fw-bold fs-5 mb-1">
            <i class="bi bi-file-earmark-plus text-success"></i>
            Buat Permohonan
        </h4>

        <p class="text-secondary small mb-0">
            Silakan pilih layanan KUA yang ingin Anda ajukan.
        </p>
    </div>

    <div class="form-pmh-card">

        <div class="form-pmh-header">
            <h4>Formulir Permohonan Layanan</h4>
            <p>Lengkapi informasi permohonan dengan benar.</p>
        </div>

        <div class="form-pmh-body">

            @if($errors->any())
                <div class="alert alert-danger small">
                    <strong>Periksa kembali formulir:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('masyarakat.permohonan.store') }}"
                  method="POST">
                @csrf

                <div class="mb-4">

                    <label for="layanan_id">
                        Jenis Layanan <span class="text-danger">*</span>
                    </label>

                    <select name="layanan_id"
                            id="layanan_id"
                            class="form-select @error('layanan_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Jenis Layanan --</option>

                        @foreach($layanan as $item)
                            <option value="{{ $item->id }}"
                                data-persyaratan="{{ json_encode(
                                    $item->persyaratan->map(function ($p) {
                                        return [
                                            'nama' => $p->nama_persyaratan,
                                            'keterangan' => $p->keterangan
                                        ];
                                    })->values()
                                ) }}"
                                {{ old('layanan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->judul }}
                            </option>
                        @endforeach

                    </select>

                    @error('layanan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Pilih layanan untuk melihat persyaratan yang harus disiapkan.
                    </div>

                    <div class="persyaratan-box" id="persyaratanBox">

                        <h6>
                            <i class="bi bi-clipboard-check me-1"></i>
                            Persyaratan Layanan
                        </h6>

                        <ul class="persyaratan-list" id="persyaratanList"></ul>

                        <p class="persyaratan-kosong" id="persyaratanKosong">
                            Belum ada persyaratan yang tercatat untuk layanan ini.
                        </p>

                        <div class="alert alert-warning small mt-3 mb-0">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Persyaratan di atas harus Anda persiapkan dan bawa
                            langsung ke Kantor Urusan Agama (KUA) Kecamatan
                            Karang Baru. Tidak perlu mengunggah dokumen melalui website.
                        </div>

                    </div>

                </div>

                <div class="mb-3">

                    <label for="keterangan">
                        Keterangan Tambahan
                    </label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              placeholder="Tuliskan informasi tambahan mengenai kebutuhan layanan Anda..."
                              maxlength="2000">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Bagian ini boleh dikosongkan jika tidak ada keterangan tambahan.
                    </div>

                </div>

                <div class="alert alert-info small mt-4 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Nomor permohonan akan dibuat otomatis setelah permohonan berhasil dikirim.
                    Simpan nomor tersebut untuk memantau status permohonan Anda.
                </div>

                <div class="form-pmh-actions">

                    <a href="{{ route('masyarakat.permohonan.index') }}"
                       class="btn btn-light border">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send-fill me-1"></i>
                        Kirim Permohonan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const layananSelect = document.getElementById('layanan_id');
    const persyaratanBox = document.getElementById('persyaratanBox');
    const persyaratanList = document.getElementById('persyaratanList');
    const persyaratanKosong = document.getElementById('persyaratanKosong');

    function tampilkanPersyaratan() {

        const selectedOption = layananSelect.options[layananSelect.selectedIndex];

        persyaratanList.innerHTML = '';
        persyaratanKosong.style.display = 'none';

        if (!layananSelect.value) {
            persyaratanBox.style.display = 'none';
            return;
        }

        persyaratanBox.style.display = 'block';

        let persyaratan = [];

        try {
            persyaratan = JSON.parse(
                selectedOption.dataset.persyaratan || '[]'
            );
        } catch (error) {
            persyaratan = [];
        }

        if (!persyaratan.length) {
            persyaratanKosong.style.display = 'block';
            return;
        }

        persyaratan.forEach(function (item) {

            const li = document.createElement('li');

            const nama = document.createElement('strong');
            nama.textContent = item.nama || 'Persyaratan';

            li.appendChild(nama);

            if (item.keterangan) {
                li.appendChild(
                    document.createTextNode(' - ' + item.keterangan)
                );
            }

            persyaratanList.appendChild(li);
        });
    }

    layananSelect.addEventListener('change', tampilkanPersyaratan);

    // Menampilkan kembali persyaratan jika form sebelumnya gagal divalidasi.
    tampilkanPersyaratan();

});
</script>

@endsection
