
@extends('layouts.applanding')

@section('title', 'Login Masyarakat')

@section('content')

<style>
    html, body {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
        overflow-x: hidden !important;
    }

    *, *::before, *::after {
        box-sizing: border-box;
    }

    body:has(.login-page-masyarakat) .top-navbar-kua {
        display: none !important;
    }

    .login-page-masyarakat {
        width: 100%;
        min-height: 100vh;
        padding: 35px 20px;
        background: radial-gradient(circle at 10% 10%, rgba(37, 99, 235, .10), transparent 30%),
                    radial-gradient(circle at 90% 90%, rgba(29, 78, 216, .08), transparent 30%), #f3f6fc;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .login-card-masyarakat {
        width: 100%;
        max-width: 930px;
        display: flex;
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(30, 64, 175, .12), 0 5px 15px rgba(0, 0, 0, .04);
        position: relative;
        z-index: 2;
    }

    .login-left-masyarakat {
        width: 45%;
        flex: 0 0 45%;
        padding: 45px 38px;
        background: linear-gradient(145deg, #102c5c 0%, #1d4ed8 50%, #2563eb 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .login-brand-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 15px;
        margin-bottom: 35px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 30px;
        background: rgba(255, 255, 255, .10);
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
    }

    .login-brand-title {
        font-size: 31px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 15px;
        color: #ffffff;
    }

    .login-brand-subtitle {
        font-size: 14px;
        line-height: 1.8;
        color: rgba(255, 255, 255, .85);
        margin: 0;
    }

    .login-illustration {
        text-align: center;
        margin-top: 30px;
    }

    .login-illustration-circle {
        width: 115px;
        height: 115px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, .10);
        border: 1px solid rgba(255, 255, 255, .25);
    }

    .login-illustration-circle i {
        font-size: 49px;
        color: #ffffff;
    }

    .login-illustration-text {
        color: rgba(255, 255, 255, .78);
        font-size: 12px;
        margin-top: 15px;
    }

    .login-right-masyarakat {
        width: 55%;
        flex: 0 0 55%;
        padding: 45px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-title {
        color: #173b76;
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .login-form-subtitle {
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .login-title-line {
        width: 45px;
        height: 4px;
        background: #2563eb;
        border-radius: 10px;
        margin-top: 14px;
        margin-bottom: 25px;
    }

    .login-alert-masyarakat {
        border-radius: 10px;
        font-size: 13px;
        padding: 11px 13px;
        margin-bottom: 17px;
        border: none;
    }

    .login-input-group {
        display: flex;
        width: 100%;
        position: relative;
        margin-bottom: 18px;
    }

    .login-input-icon {
        width: 46px;
        min-width: 46px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        border: 1px solid #d8e5f7;
        border-right: none;
        border-radius: 9px 0 0 9px;
        color: #2563eb;
        font-size: 15px;
    }

    .login-input-masyarakat {
        width: 100%;
        height: 49px;
        border: 1px solid #d8e5f7;
        border-radius: 0 9px 9px 0;
        padding: 0 14px;
        font-size: 13px;
        color: #1e293b;
        outline: none;
        background: #ffffff;
        transition: .2s;
    }

    .login-input-masyarakat:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .login-password-wrapper {
        position: relative;
        flex: 1;
    }

    .login-password-wrapper .login-input-masyarakat {
        padding-right: 45px;
        border-radius: 0 9px 9px 0;
    }

    .btn-show-password-masyarakat {
        position: absolute;
        top: 0;
        right: 0;
        width: 44px;
        height: 49px;
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
    }

    .login-options-masyarakat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 3px 0 20px;
        font-size: 12px;
        color: #64748b;
    }

    .login-register-text {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 21px;
    }

    .login-register-link {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .login-button-group {
        display: flex;
        width: 100%;
        gap: 10px;
    }

    .login-button {
        flex: 1;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-login-biru {
        border: none;
        background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(37, 99, 235, .20);
    }

    .btn-login-kembali {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #d6e5fa;
    }

    .login-back-wrapper {
        text-align: center;
        margin-top: 22px;
    }

    .login-back-link {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    @media(max-width: 768px) {
        .login-card-masyarakat {
            max-width: 460px;
            flex-direction: column;
        }

        .login-left-masyarakat,
        .login-right-masyarakat {
            width: 100%;
            flex: 0 0 100%;
            padding: 30px 22px;
        }
    }
</style>

<div class="login-page-masyarakat">
    <div class="login-card-masyarakat">

        {{-- PANEL KIRI --}}
        <div class="login-left-masyarakat">
            <div class="login-brand-masyarakat">
                <div class="login-brand-label">
                    <i class="fas fa-users"></i>
                    PORTAL MASYARAKAT
                </div>

                <h1 class="login-brand-title">
                    Selamat Datang<br>Kembali!
                </h1>

                <p class="login-brand-subtitle">
                    Masuk ke akun masyarakat Anda untuk memberikan tanggapan dan mengakses layanan KUA.
                </p>
            </div>

            <div class="login-illustration">
                <div class="login-illustration-circle">
                    <i class="fas fa-user-circle"></i>
                </div>

                <p class="login-illustration-text">
                    Portal Layanan Masyarakat
                </p>
            </div>
        </div>

        {{-- PANEL KANAN / FORM --}}
        <div class="login-right-masyarakat">
            <div class="login-form-header">
                <h2 class="login-form-title">Login Masyarakat</h2>

                <p class="login-form-subtitle">
                    Silakan masukkan email dan password untuk masuk.
                </p>

                <div class="login-title-line"></div>
            </div>

            {{-- ALERT ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger login-alert-masyarakat">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- ALERT ERROR LOGIN --}}
            @if (session('error'))
                <div class="alert alert-danger login-alert-masyarakat">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- ALERT MENUNGGU PERSETUJUAN ADMIN --}}
            @if (session('pending'))
                <div class="alert alert-warning login-alert-masyarakat">
                    <i class="fas fa-clock me-1"></i>
                    {{ session('pending') }}
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form action="{{ url('/masyarakat/login') }}" method="POST">
                @csrf

                {{-- MENANGKAP PARAMETER REDIRECT DARI URL BERITA --}}
                @if(request()->has('redirect'))
                    <input
                        type="hidden"
                        name="redirect"
                        value="{{ request()->query('redirect') }}">
                @endif

                {{-- EMAIL --}}
                <div class="login-input-group">
                    <div class="login-input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>

                    <input
                        type="email"
                        name="email"
                        class="login-input-masyarakat"
                        placeholder="Masukkan alamat email"
                        value="{{ old('email') }}"
                        required>
                </div>

                {{-- PASSWORD --}}
                <div class="login-input-group">
                    <div class="login-input-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="login-password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="passwordMasyarakat"
                            class="login-input-masyarakat"
                            placeholder="Masukkan password"
                            required>

                        <button
                            type="button"
                            class="btn-show-password-masyarakat"
                            onclick="togglePasswordMasyarakat()">
                            <i class="fas fa-eye" id="eyeIconMasyarakat"></i>
                        </button>
                    </div>
                </div>

                <div class="login-register-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="login-register-link">
                        Silahkan Registrasi
                    </a>
                </div>

                <div class="login-button-group">
                    <button type="submit" class="login-button btn-login-biru">
                        <i class="fas fa-sign-in-alt"></i> MASUK
                    </button>

                    <a href="{{ url('/') }}" class="login-button btn-login-kembali">
                        <i class="fas fa-arrow-left"></i> KEMBALI
                    </a>
                </div>
            </form>

            <div class="login-back-wrapper">
                <a href="{{ url('/') }}" class="login-back-link">
                    <i class="fas fa-home me-1"></i>
                    Kembali ke Halaman Beranda
                </a>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePasswordMasyarakat() {
        const password = document.getElementById('passwordMasyarakat');
        const eyeIcon = document.getElementById('eyeIconMasyarakat');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>

@endsection
