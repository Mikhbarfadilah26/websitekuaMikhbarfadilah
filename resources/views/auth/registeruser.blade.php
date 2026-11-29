@extends('layouts.applanding')

@section('title', 'Registrasi Masyarakat - KUA Karang Baru')

@section('content')

<style>
    /* SEMBUNYIKAN NAVBAR */
    body:has(.register-page-kua) .top-navbar-kua {
        display: none !important;
    }

    body:has(.register-page-kua) {
        margin: 0;
        background: #eef5ff;
    }

    /* HALAMAN */
    .register-page-kua {
        width: 100%;
        min-height: 100vh;
        padding: 35px 15px;
        background:
            radial-gradient(circle at top left, rgba(0, 195, 255, .22), transparent 35%),
            radial-gradient(circle at bottom right, rgba(0, 92, 255, .18), transparent 35%),
            linear-gradient(135deg, #e9f5ff, #f4f7ff);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* CARD UTAMA - LEBIH PROPORSIONAL */
    .register-card-split {
        display: grid;
        grid-template-columns: 0.85fr 1.15fr;
        width: 100%;
        max-width: 760px;
        min-height: 550px;
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 50px rgba(0, 75, 160, .16);
        border: 1px solid rgba(255, 255, 255, .8);
    }

    /* KOLOM KIRI */
    .register-left-side {
        background: linear-gradient(145deg, #00c6ff 0%, #0072ff 55%, #0047d4 100%);
        color: #ffffff;
        padding: 35px 27px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .register-left-side::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        top: -90px;
        right: -100px;
    }

    .register-left-side::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .10);
        bottom: -85px;
        left: -75px;
    }

    .register-brand-content,
    .register-info {
        position: relative;
        z-index: 2;
    }

    /* IKON PENGGANTI LOGO */
    .register-brand-icon {
        width: 78px;
        height: 78px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .2);
        border: 2px solid rgba(255, 255, 255, .55);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        color: #ffffff;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(0, 40, 120, .15);
    }

    .register-brand-title {
        font-size: 27px;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 12px;
        letter-spacing: .2px;
    }

    .register-brand-subtitle {
        font-size: 13px;
        line-height: 1.8;
        color: rgba(255, 255, 255, .95);
        margin: 0;
    }

    /* INFORMASI KIRI */
    .register-info {
        margin-top: 38px;
    }

    .register-info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .register-info-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(255, 255, 255, .2);
        border: 1px solid rgba(255, 255, 255, .25);
        font-size: 14px;
    }

    .register-info-text {
        font-size: 11.5px;
        line-height: 1.6;
        color: #ffffff;
    }

    /* KOLOM KANAN */
    .register-right-side {
        padding: 35px 36px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .register-form-title {
        font-size: 25px;
        font-weight: 800;
        color: #0755c9;
        margin-bottom: 5px;
        letter-spacing: .5px;
    }

    .register-form-subtitle {
        font-size: 12px;
        color: #718096;
        margin-bottom: 20px;
    }

    /* NOTIFIKASI BERHASIL */
    .register-success-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px;
        margin-bottom: 17px;
        border: 1px solid #86efac;
        border-radius: 11px;
        background: #dcfce7;
        color: #166534;
        font-size: 11.5px;
        line-height: 1.65;
    }

    .register-success-alert .success-icon {
        font-size: 23px;
        flex-shrink: 0;
        color: #16a34a;
    }

    .register-success-alert strong {
        display: block;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .register-success-alert p {
        margin: 0;
    }

    .register-success-alert .btn-close {
        margin-left: auto;
        flex-shrink: 0;
        font-size: 10px;
    }

    /* ALERT ERROR */
    .register-alert-kua {
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 15px;
        padding: 10px 12px;
    }

    /* INPUT */
    .register-input-group {
        display: flex;
        width: 100%;
        margin-bottom: 12px;
    }

    .register-input-icon {
        width: 42px;
        min-width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf4ff;
        border: 1px solid #cfe3ff;
        border-right: none;
        border-radius: 9px 0 0 9px;
        color: #0875e1;
        font-size: 14px;
    }

    .register-input-kua {
        height: 42px;
        flex: 1;
        min-width: 0;
        border: 1px solid #cfe0f5;
        border-radius: 0 9px 9px 0;
        padding: 0 12px;
        font-size: 12px;
        color: #243b53;
        outline: none;
        background: #fbfdff;
        transition: .2s ease;
    }

    .register-input-kua::placeholder {
        color: #94a3b8;
    }

    .register-input-kua:focus {
        border-color: #008cff;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(0, 140, 255, .12);
    }

    /* TEXTAREA */
    .register-textarea {
        height: 68px;
        padding-top: 11px;
        resize: vertical;
    }

    /* PASSWORD */
    .register-password-wrapper {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .register-password-wrapper .register-input-kua {
        width: 100%;
        padding-right: 40px;
    }

    .btn-show-register-password {
        position: absolute;
        top: 0;
        right: 0;
        width: 40px;
        height: 42px;
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-show-register-password:hover {
        color: #007bff;
    }

    /* TOMBOL DAFTAR */
    .register-btn {
        width: 100%;
        height: 44px;
        margin-top: 4px;
        border: none;
        border-radius: 9px;
        background: linear-gradient(100deg, #008cff, #005bea);
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .2s ease;
        box-shadow: 0 6px 16px rgba(0, 91, 234, .23);
    }

    .register-btn:hover {
        background: linear-gradient(100deg, #0074e8, #003fbd);
        transform: translateY(-2px);
        box-shadow: 0 9px 20px rgba(0, 91, 234, .3);
    }

    /* LINK LOGIN */
    .register-login-wrapper {
        margin-top: 17px;
        text-align: center;
        font-size: 12px;
        color: #718096;
    }

    .register-login-link {
        color: #006de5;
        text-decoration: none;
        font-weight: 800;
    }

    .register-login-link:hover {
        color: #0047b8;
        text-decoration: underline;
    }

    /* KEMBALI */
    .register-back-wrapper {
        margin-top: 13px;
        text-align: center;
    }

    .register-back-link {
        font-size: 11.5px;
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .register-back-link:hover {
        color: #006de5;
    }

    /* RESPONSIVE TABLET */
    @media (max-width: 768px) {
        .register-card-split {
            max-width: 470px;
            grid-template-columns: 1fr;
        }

        .register-left-side {
            padding: 25px;
        }

        .register-brand-icon {
            width: 60px;
            height: 60px;
            font-size: 27px;
            border-radius: 16px;
            margin-bottom: 15px;
        }

        .register-brand-title {
            font-size: 23px;
        }

        .register-info {
            display: none;
        }

        .register-right-side {
            padding: 28px 25px;
        }
    }

    /* RESPONSIVE HP */
    @media (max-width: 480px) {
        .register-page-kua {
            padding: 15px 10px;
            align-items: flex-start;
        }

        .register-card-split {
            border-radius: 16px;
        }

        .register-left-side {
            padding: 22px 20px;
        }

        .register-brand-title {
            font-size: 21px;
        }

        .register-brand-subtitle {
            font-size: 12px;
        }

        .register-right-side {
            padding: 24px 19px;
        }

        .register-form-title {
            font-size: 22px;
        }
    }
</style>

<div class="register-page-kua">

    <div class="register-card-split">

        {{-- KOLOM KIRI --}}
        <div class="register-left-side">

            <div class="register-brand-content">

                {{-- IKON TANPA LOGO GAMBAR --}}
                <div class="register-brand-icon">
                    <i class="fas fa-user-plus"></i>
                </div>

                <h1 class="register-brand-title">
                    Buat Akun<br>
                    Masyarakat
                </h1>

                <p class="register-brand-subtitle">
                    Daftarkan akun Anda untuk mendapatkan akses
                    ke Sistem Informasi Layanan KUA Karang Baru.
                </p>

            </div>

            {{-- INFORMASI REGISTRASI --}}
            <div class="register-info">

                <div class="register-info-item">
                    <div class="register-info-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div class="register-info-text">
                        Isi data pendaftaran dengan benar.
                    </div>
                </div>

                <div class="register-info-item">
                    <div class="register-info-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="register-info-text">
                        Akun akan diperiksa dan disetujui
                        oleh Admin atau Petugas KUA.
                    </div>
                </div>

                <div class="register-info-item">
                    <div class="register-info-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="register-info-text">
                        Setelah disetujui, Anda dapat login
                        menggunakan email dan password.
                    </div>
                </div>

            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="register-right-side">

            <h2 class="register-form-title">
                Registrasi
            </h2>

            <p class="register-form-subtitle">
                Silakan isi data untuk membuat akun masyarakat.
            </p>

            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="register-success-alert">

                    <i class="fas fa-check-circle success-icon"></i>

                    <div>
                        <strong>Selamat! Registrasi Berhasil.</strong>
                        <p>
                            Akun masyarakat Anda berhasil didaftarkan.
                            Silakan tunggu persetujuan Admin atau Petugas KUA
                            sebelum dapat melakukan login dan mengakses
                            Dashboard Masyarakat.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        onclick="this.parentElement.remove()"
                        aria-label="Tutup">
                    </button>

                </div>
            @endif

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger register-alert-kua">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- FORM REGISTRASI --}}
            <form action="{{ route('register.proses') }}" method="POST">
                @csrf

                {{-- NAMA --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <input
                        type="text"
                        name="nama"
                        class="register-input-kua"
                        placeholder="Nama Lengkap"
                        value="{{ old('nama') }}"
                        autocomplete="name"
                        required>
                </div>

                {{-- EMAIL --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>

                    <input
                        type="email"
                        name="email"
                        class="register-input-kua"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required>
                </div>

                {{-- NOMOR HP --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-phone"></i>
                    </div>

                    <input
                        type="text"
                        name="no_hp"
                        class="register-input-kua"
                        placeholder="Nomor HP"
                        value="{{ old('no_hp') }}"
                        autocomplete="tel"
                        required>
                </div>

                {{-- ALAMAT --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <textarea
                        name="alamat"
                        class="register-input-kua register-textarea"
                        placeholder="Alamat Lengkap"
                        required>{{ old('alamat') }}</textarea>
                </div>

                {{-- PASSWORD --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="register-password-wrapper">
                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            class="register-input-kua"
                            placeholder="Password minimal 6 karakter"
                            autocomplete="new-password"
                            required>

                        <button
                            type="button"
                            class="btn-show-register-password"
                            onclick="toggleRegisterPassword('registerPassword', 'registerEyeIcon')"
                            aria-label="Tampilkan password">
                            <i class="fas fa-eye" id="registerEyeIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="register-input-group">
                    <div class="register-input-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="register-password-wrapper">
                        <input
                            type="password"
                            id="registerPasswordConfirmation"
                            name="password_confirmation"
                            class="register-input-kua"
                            placeholder="Konfirmasi password"
                            autocomplete="new-password"
                            required>

                        <button
                            type="button"
                            class="btn-show-register-password"
                            onclick="toggleRegisterPassword('registerPasswordConfirmation', 'registerEyeConfirmationIcon')"
                            aria-label="Tampilkan konfirmasi password">
                            <i class="fas fa-eye" id="registerEyeConfirmationIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- BUTTON DAFTAR --}}
                <button type="submit" class="register-btn">
                    <i class="fas fa-user-plus me-2"></i>
                    DAFTAR AKUN
                </button>

            </form>

            {{-- LOGIN --}}
            <div class="register-login-wrapper">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="register-login-link">
                    Login di sini
                </a>
            </div>

            {{-- KEMBALI --}}
            <div class="register-back-wrapper">
                <a href="{{ route('landing.beranda') }}" class="register-back-link">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Beranda Website
                </a>
            </div>

        </div>

    </div>

</div>

<script>
    function toggleRegisterPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) {
            return;
        }

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection
