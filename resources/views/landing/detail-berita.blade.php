
@extends('layouts.applanding')

@section('title', $berita->judul . ' | KUA Karang Baru')

@section('content')

@php
    use App\Models\KomentarBerita;
    use App\Models\Berita;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Str;

    $guardMasyarakat = Auth::guard('masyarakat');

    $komentarBerita = KomentarBerita::with('masyarakat')
        ->where('berita_id', $berita->id)
        ->latest()
        ->get();

    $beritaTerbaru = Berita::where('id', '!=', $berita->id)
        ->latest()
        ->take(5)
        ->get();

    $isSiapKomentar = $guardMasyarakat->check()
        && session('izin_komentar_berita') === true;

    $masyarakatLogin = $isSiapKomentar
        ? $guardMasyarakat->user()
        : null;

    $statusMasyarakat = strtolower(trim(
        $masyarakatLogin->status ?? ''
    ));

    $bolehKomentar = $masyarakatLogin
        && $statusMasyarakat === 'disetujui';
@endphp

{{-- =====================================================
    HEADER BERITA
===================================================== --}}

<section class="detail-hero">
    <div class="container">

        <div class="detail-breadcrumb">
            <a href="{{ route('landing') }}">
                <i class="bi bi-house-door me-1"></i> Beranda
            </a>

            <i class="bi bi-chevron-right"></i>

            <a href="{{ route('landing.berita') }}">Berita</a>

            <i class="bi bi-chevron-right"></i>

            <span>Detail Berita</span>
        </div>

        <div class="hero-content">

            <div class="hero-label">
                <i class="bi bi-newspaper me-2"></i>
                INFORMASI KUA KARANG BARU
            </div>

            <h1>{{ $berita->judul }}</h1>

            <div class="hero-meta">

                <span>
                    <i class="bi bi-calendar3"></i>
                    {{ $berita->created_at->translatedFormat('d F Y') }}
                </span>

                <span>
                    <i class="bi bi-building"></i>
                    KUA Kecamatan Karang Baru
                </span>

                <span>
                    <i class="bi bi-chat-dots"></i>
                    {{ $komentarBerita->count() }} Komentar
                </span>

            </div>

        </div>
    </div>
</section>


{{-- =====================================================
    KONTEN UTAMA
===================================================== --}}

<section class="detail-section">
    <div class="container">

        <div class="row g-4">

            {{-- ARTIKEL --}}
            <div class="col-lg-8">

                <article class="article-card">

                    {{-- FOTO BERITA --}}
                    @if($berita->foto)
                        <div class="article-cover">

                            <img
                                src="{{ asset('foto/berita/' . basename($berita->foto)) }}"
                                alt="{{ $berita->judul }}"
                                onerror="this.style.display='none'">

                            <div class="cover-overlay"></div>

                        </div>
                    @endif

                    {{-- ISI ARTIKEL --}}
                    <div class="article-body">

                        <div class="article-meta">

                            <span>
                                <i class="bi bi-calendar-event"></i>
                                {{ $berita->created_at->translatedFormat('d F Y') }}
                            </span>

                            <span>
                                <i class="bi bi-geo-alt"></i>
                                Karang Baru, Aceh Tamiang
                            </span>

                        </div>

                        <h2>{{ $berita->judul }}</h2>

                        <div class="article-divider"></div>

                        <div class="article-content">
                            {!! $berita->isi !!}
                        </div>

                        {{-- BAGIKAN BERITA --}}
                        <div class="share-section">

                            <div>
                                <strong>Bagikan Informasi</strong>
                                <small>Bantu sebarkan informasi KUA kepada masyarakat.</small>
                            </div>

                            <div class="share-buttons">

                                <a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="share-btn facebook"
                                    aria-label="Bagikan ke Facebook">

                                    <i class="bi bi-facebook"></i>
                                </a>

                                <a
                                    href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' ' . request()->fullUrl()) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="share-btn whatsapp"
                                    aria-label="Bagikan ke WhatsApp">

                                    <i class="bi bi-whatsapp"></i>
                                </a>

                                <button
                                    type="button"
                                    class="share-btn copy-link"
                                    onclick="salinLinkBerita()"
                                    aria-label="Salin tautan">

                                    <i class="bi bi-link-45deg"></i>
                                </button>

                            </div>

                        </div>

                    </div>
                </article>


                {{-- =================================================
                    KOMENTAR
                ================================================== --}}

                <section class="comment-card mt-4" id="komentar">

                    {{-- HEADER KOMENTAR --}}
                    <div class="comment-heading">

                        <div>
                            <span class="section-eyebrow">
                                RUANG DISKUSI
                            </span>

                            <h3>Komentar Pembaca</h3>

                            <p>
                                Sampaikan pendapat dan pertanyaan Anda
                                mengenai informasi ini.
                            </p>
                        </div>

                        <div class="comment-count">
                            <i class="bi bi-chat-dots"></i>
                            <span>{{ $komentarBerita->count() }}</span>
                        </div>

                    </div>


                    {{-- NOTIFIKASI --}}
                    @if(session('success'))
                        <div class="alert alert-success rounded-3 mt-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-warning rounded-3 mt-4">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 mt-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    {{-- FORM KOMENTAR --}}
                    <div class="comment-form-area">

                        {{-- BELUM LOGIN ATAU BELUM MELALUI PROSES IZIN --}}
                        @if(!$isSiapKomentar)

                            <div class="login-box">

                                <div class="login-icon">
                                    <i class="bi bi-person-lock"></i>
                                </div>

                                <div class="login-content">

                                    <h5>Ingin ikut berkomentar?</h5>

                                    <p>
                                        Silakan login menggunakan akun masyarakat
                                        yang telah disetujui oleh Admin KUA.
                                    </p>

                                    <a
                                        href="{{ route('masyarakat.login', [
                                            'redirect' => route('berita.detail', $berita->slug) . '#komentar'
                                        ]) }}"
                                        class="btn-comment">

                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                        Login untuk Berkomentar
                                    </a>

                                </div>
                            </div>

                        {{-- AKUN BELUM DISETUJUI --}}
                        @elseif(!$bolehKomentar)

                            <div class="login-box">

                                <div class="login-icon warning-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <div class="login-content">

                                    <h5>Akun Belum Disetujui</h5>

                                    <p class="mb-0">
                                        Anda dapat memberikan komentar setelah
                                        akun masyarakat disetujui oleh Admin KUA.
                                    </p>

                                </div>
                            </div>

                        {{-- AKUN SUDAH DISETUJUI --}}
                        @else

                            <form
                                action="{{ route('berita.komentar.store', $berita->slug) }}"
                                method="POST">

                                @csrf

                                <div class="comment-form-user">

                                    <div class="user-avatar">
                                        {{ strtoupper(substr($masyarakatLogin->nama ?? 'M', 0, 1)) }}
                                    </div>

                                    <div class="comment-form-content">

                                        <div class="logged-user">
                                            <strong>{{ $masyarakatLogin->nama }}</strong>
                                            <span>
                                                <i class="bi bi-patch-check-fill"></i>
                                                Akun Terverifikasi
                                            </span>
                                        </div>

                                        <textarea
                                            name="isi_komentar"
                                            rows="4"
                                            maxlength="2000"
                                            class="form-control comment-textarea @error('isi_komentar') is-invalid @enderror"
                                            placeholder="Tuliskan komentar atau pertanyaan Anda..."
                                            required>{{ old('isi_komentar') }}</textarea>

                                        @error('isi_komentar')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <div class="comment-form-footer">

                                            <small>
                                                <i class="bi bi-info-circle me-1"></i>
                                                Maksimal 2000 karakter.
                                            </small>

                                            <button type="submit" class="btn-comment">
                                                <i class="bi bi-send-fill me-2"></i>
                                                Kirim Komentar
                                            </button>

                                        </div>

                                    </div>
                                </div>
                            </form>

                        @endif

                    </div>


                    {{-- DAFTAR KOMENTAR --}}
                    <div class="comment-list">

                        <div class="comment-list-heading">
                            <h4>
                                <i class="bi bi-chat-square-text me-2"></i>
                                Komentar Pengunjung
                            </h4>

                            <span>
                                {{ $komentarBerita->count() }} komentar
                            </span>
                        </div>

                        @forelse($komentarBerita as $komentar)

                            <div class="comment-item">

                                <div class="comment-avatar">
                                    {{ strtoupper(substr($komentar->masyarakat->nama ?? 'M', 0, 1)) }}
                                </div>

                                <div class="comment-main">

                                    <div class="comment-user">

                                        <strong>
                                            {{ $komentar->masyarakat->nama ?? 'Masyarakat' }}
                                        </strong>

                                        <small>
                                            {{ $komentar->created_at?->diffForHumans() ?? '-' }}
                                        </small>

                                    </div>

                                    <div class="comment-message">
                                        {{ $komentar->isi_komentar }}
                                    </div>

                                    {{-- TANGGAPAN ADMIN / PETUGAS --}}
                                    @if($komentar->tanggapan)

                                        <div class="official-reply">

                                            <div class="reply-heading">

                                                <div class="reply-icon">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                </div>

                                                <div>

                                                    @if($komentar->dibalas_oleh === 'admin')

                                                        <strong>Tanggapan Admin KUA</strong>

                                                    @elseif($komentar->dibalas_oleh === 'petugas')

                                                        <strong>Tanggapan Petugas KUA</strong>

                                                    @else

                                                        <strong>Tanggapan KUA</strong>

                                                    @endif

                                                    <small>
                                                        KUA Kecamatan Karang Baru
                                                    </small>

                                                </div>

                                            </div>

                                            <div class="reply-message">
                                                {{ $komentar->tanggapan }}
                                            </div>

                                        </div>

                                    @endif

                                </div>
                            </div>

                        @empty

                            <div class="empty-comments">

                                <div class="empty-icon">
                                    <i class="bi bi-chat-square-dots"></i>
                                </div>

                                <h5>Belum Ada Komentar</h5>

                                <p>
                                    Belum ada komentar pada berita ini.
                                    Jadilah yang pertama memberikan tanggapan.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </section>

            </div>


            {{-- =================================================
                SIDEBAR
            ================================================== --}}

            <div class="col-lg-4">

                <aside class="news-sidebar">

                    {{-- BERITA TERBARU --}}
                    <div class="sidebar-card">

                        <div class="sidebar-heading">
                            <span class="sidebar-heading-line"></span>
                            <h4>Berita Terbaru</h4>
                        </div>

                        <div class="latest-news-list">

                            @forelse($beritaTerbaru as $item)

                                <a
                                    href="{{ route('berita.detail', $item->slug) }}"
                                    class="latest-news-item">

                                    @if($item->foto)

                                        <img
                                            src="{{ asset('foto/berita/' . basename($item->foto)) }}"
                                            alt="{{ $item->judul }}"
                                            onerror="this.style.display='none'">

                                    @else

                                        <div class="news-placeholder">
                                            <i class="bi bi-newspaper"></i>
                                        </div>

                                    @endif

                                    <div class="latest-news-info">

                                        <small>
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $item->created_at->translatedFormat('d M Y') }}
                                        </small>

                                        <h6>
                                            {{ Str::limit($item->judul, 65) }}
                                        </h6>

                                    </div>

                                </a>

                            @empty

                                <p class="text-muted small">
                                    Belum ada berita lainnya.
                                </p>

                            @endforelse

                        </div>

                    </div>


                    {{-- INFORMASI KUA --}}
                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <span class="contact-eyebrow">
                            PELAYANAN MASYARAKAT
                        </span>

                        <h4>KUA Kecamatan Karang Baru</h4>

                        <p>
                            Melayani masyarakat dengan ikhlas, ramah,
                            profesional, dan penuh tanggung jawab.
                        </p>

                        <a href="{{ route('landing.kontak') }}">
                            Informasi Kontak
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                    </div>

                </aside>

            </div>

        </div>
    </div>
</section>


{{-- =====================================================
    JAVASCRIPT
===================================================== --}}

<script>
    function salinLinkBerita() {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(window.location.href)
                .then(function () {
                    alert('Tautan berita berhasil disalin.');
                })
                .catch(function () {
                    alert('Tidak dapat menyalin tautan berita.');
                });
        } else {
            const input = document.createElement('textarea');
            input.value = window.location.href;
            document.body.appendChild(input);
            input.select();

            try {
                document.execCommand('copy');
                alert('Tautan berita berhasil disalin.');
            } catch (error) {
                alert('Tidak dapat menyalin tautan berita.');
            }

            document.body.removeChild(input);
        }
    }
</script>


{{-- =====================================================
    CSS DESAIN
===================================================== --}}

<style>
    :root {
        --green: #16834a;
        --green-dark: #11643a;
        --green-deep: #10472e;
        --green-soft: #edf8f0;
        --green-light: #f5faf6;
        --text-dark: #1e3327;
        --text-body: #526458;
        --text-muted: #89998e;
        --border: #e5eee7;
        --white: #ffffff;
        --shadow: 0 12px 35px rgba(22, 75, 43, .055);
    }

    /* HERO */

    .detail-hero {
        position: relative;
        overflow: hidden;
        padding: 58px 0 65px;
        background:
            radial-gradient(circle at 90% 15%, rgba(87, 180, 112, .17), transparent 28%),
            linear-gradient(135deg, #e9f6ec 0%, #f5faf6 55%, #eaf5ed 100%);
        border-bottom: 1px solid var(--border);
    }

    .detail-hero::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border: 45px solid rgba(22, 131, 74, .045);
        border-radius: 50%;
        right: -90px;
        bottom: -160px;
        pointer-events: none;
    }

    .detail-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 11px;
        margin-bottom: 28px;
        color: var(--text-muted);
        font-size: 13px;
    }

    .detail-breadcrumb a {
        color: var(--green);
        text-decoration: none;
        font-weight: 600;
    }

    .detail-breadcrumb a:hover {
        color: var(--green-dark);
    }

    .detail-breadcrumb i {
        font-size: 10px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 950px;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        background: rgba(22, 131, 74, .10);
        color: var(--green-dark);
        padding: 9px 16px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 19px;
    }

    .hero-content h1 {
        color: var(--green-deep);
        font-size: clamp(27px, 4vw, 43px);
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.7px;
        margin-bottom: 23px;
    }

    .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 24px;
        color: #6b8172;
        font-size: 13px;
    }

    .hero-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .hero-meta i {
        color: var(--green);
    }

    /* MAIN SECTION */

    .detail-section {
        padding: 48px 0 75px;
        background: #f7faf7;
    }

    .article-card,
    .comment-card,
    .sidebar-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 19px;
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    /* ARTICLE COVER */

    .article-cover {
        position: relative;
        width: 100%;
        height: 420px;
        overflow: hidden;
        background: #eaf3eb;
    }

    .article-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .article-card:hover .article-cover img {
        transform: scale(1.025);
    }

    .cover-overlay {
        position: absolute;
        inset: 55% 0 0;
        background: linear-gradient(transparent, rgba(12, 42, 25, .13));
        pointer-events: none;
    }

    /* ARTICLE BODY */

    .article-body {
        padding: 36px 39px;
    }

    .article-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px 22px;
        color: var(--text-muted);
        font-size: 12px;
        margin-bottom: 19px;
    }

    .article-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .article-meta i {
        color: var(--green);
    }

    .article-body h2 {
        color: var(--text-dark);
        font-size: 26px;
        line-height: 1.4;
        font-weight: 800;
        margin-bottom: 19px;
    }

    .article-divider {
        width: 55px;
        height: 4px;
        background: var(--green);
        border-radius: 5px;
        margin-bottom: 25px;
    }

    .article-content {
        color: #46594c;
        font-size: 15px;
        line-height: 1.95;
        overflow-wrap: anywhere;
    }

    .article-content p {
        margin-bottom: 19px;
    }

    .article-content h1,
    .article-content h2,
    .article-content h3,
    .article-content h4 {
        color: var(--green-deep);
        font-weight: 750;
        line-height: 1.5;
        margin-top: 25px;
        margin-bottom: 13px;
    }

    .article-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 15px 0;
    }

    .article-content iframe {
        max-width: 100%;
        border-radius: 12px;
    }

    .article-content a {
        color: var(--green);
        font-weight: 600;
    }

    /* SHARE */

    .share-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        border-top: 1px solid var(--border);
        margin-top: 35px;
        padding-top: 24px;
    }

    .share-section strong {
        display: block;
        color: var(--text-dark);
        font-size: 14px;
        margin-bottom: 3px;
    }

    .share-section small {
        color: var(--text-muted);
        font-size: 11px;
    }

    .share-buttons {
        display: flex;
        gap: 9px;
    }

    .share-btn {
        width: 39px;
        height: 39px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 0;
        border-radius: 11px;
        font-size: 17px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .share-btn:hover {
        transform: translateY(-3px);
    }

    .facebook {
        background: #edf3ff;
        color: #2361bd;
    }

    .whatsapp {
        background: #e9f8ee;
        color: #1a9c50;
    }

    .copy-link {
        background: #f0f3f1;
        color: #526458;
    }

    /* COMMENT CARD */

    .comment-card {
        padding: 32px;
    }

    .comment-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 23px;
        border-bottom: 1px solid var(--border);
    }

    .section-eyebrow {
        color: var(--green);
        font-size: 10px;
        letter-spacing: 1.8px;
        font-weight: 800;
    }

    .comment-heading h3 {
        color: var(--text-dark);
        font-size: 23px;
        font-weight: 800;
        margin: 7px 0 5px;
    }

    .comment-heading p {
        color: var(--text-muted);
        font-size: 12px;
        margin: 0;
        line-height: 1.7;
    }

    .comment-count {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-shrink: 0;
        background: var(--green-soft);
        color: var(--green-dark);
        border-radius: 15px;
        font-size: 17px;
        font-weight: 800;
    }

    /* COMMENT FORM */

    .comment-form-area {
        padding: 25px 0;
        border-bottom: 1px solid var(--border);
    }

    .login-box {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 22px;
        border-radius: 15px;
        background: var(--green-light);
        border: 1px solid #dcece0;
    }

    .login-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #dcefe1;
        color: var(--green);
        font-size: 21px;
    }

    .warning-icon {
        background: #fff4d9;
        color: #b17a0b;
    }

    .login-content {
        flex: 1;
    }

    .login-content h5 {
        color: var(--text-dark);
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .login-content p {
        color: var(--text-body);
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 13px;
    }

    .btn-comment {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: none;
        border-radius: 10px;
        padding: 11px 17px;
        background: var(--green);
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .btn-comment:hover {
        background: var(--green-dark);
        color: white;
        transform: translateY(-2px);
    }

    .comment-form-user {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .user-avatar,
    .comment-avatar {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e2f2e6;
        color: var(--green-dark);
        font-size: 16px;
        font-weight: 800;
    }

    .comment-form-content {
        flex: 1;
        min-width: 0;
    }

    .logged-user {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 11px;
    }

    .logged-user strong {
        color: var(--text-dark);
        font-size: 14px;
    }

    .logged-user span {
        color: var(--green);
        font-size: 10px;
        font-weight: 700;
    }

    .comment-textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #dce8de;
        border-radius: 12px;
        background: #fcfdfc;
        font-size: 13px;
        resize: vertical;
        transition: .2s ease;
    }

    .comment-textarea:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(22, 131, 74, .09);
        outline: none;
    }

    .comment-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 13px;
    }

    .comment-form-footer small {
        color: var(--text-muted);
        font-size: 11px;
    }

    /* COMMENT LIST */

    .comment-list {
        padding-top: 25px;
    }

    .comment-list-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
    }

    .comment-list-heading h4 {
        color: var(--text-dark);
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .comment-list-heading h4 i {
        color: var(--green);
    }

    .comment-list-heading span {
        color: var(--text-muted);
        font-size: 11px;
    }

    .comment-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 0;
        border-bottom: 1px solid #edf2ee;
    }

    .comment-item:last-child {
        border-bottom: none;
        padding-bottom: 5px;
    }

    .comment-main {
        flex: 1;
        min-width: 0;
    }

    .comment-user {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 8px;
    }

    .comment-user strong {
        color: var(--text-dark);
        font-size: 13px;
    }

    .comment-user small {
        color: var(--text-muted);
        font-size: 10px;
    }

    .comment-message {
        color: #46594c;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* BALASAN RESMI KUA */

    .official-reply {
        margin-top: 15px;
        padding: 15px 16px;
        background: #f0f8f2;
        border: 1px solid #dceee0;
        border-left: 4px solid var(--green);
        border-radius: 11px;
    }

    .reply-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
    }

    .reply-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #dcefe1;
        color: var(--green);
        border-radius: 9px;
        font-size: 15px;
    }

    .reply-heading strong {
        display: block;
        color: var(--green-dark);
        font-size: 12px;
        font-weight: 800;
    }

    .reply-heading small {
        display: block;
        color: var(--text-muted);
        font-size: 10px;
        margin-top: 2px;
    }

    .reply-message {
        color: #435c49;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* EMPTY COMMENTS */

    .empty-comments {
        text-align: center;
        padding: 40px 15px 25px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        background: var(--green-soft);
        color: #75a886;
        border-radius: 19px;
        font-size: 28px;
    }

    .empty-comments h5 {
        color: var(--text-dark);
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .empty-comments p {
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.7;
        max-width: 320px;
        margin: auto;
    }

    /* SIDEBAR */

    .news-sidebar {
        position: sticky;
        top: 25px;
    }

    .sidebar-card {
        padding: 25px;
    }

    .sidebar-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
    }

    .sidebar-heading-line {
        width: 4px;
        height: 24px;
        border-radius: 5px;
        background: var(--green);
    }

    .sidebar-heading h4 {
        color: var(--text-dark);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .latest-news-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 0;
        border-bottom: 1px solid #edf2ee;
        text-decoration: none;
        transition: .2s ease;
    }

    .latest-news-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .latest-news-item:hover {
        transform: translateX(3px);
    }

    .latest-news-item img,
    .news-placeholder {
        width: 90px;
        height: 72px;
        flex-shrink: 0;
        border-radius: 10px;
        object-fit: cover;
        background: #edf5ee;
    }

    .news-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--green);
        font-size: 24px;
    }

    .latest-news-info {
        min-width: 0;
    }

    .latest-news-info small {
        color: var(--text-muted);
        font-size: 10px;
    }

    .latest-news-info h6 {
        color: #344b3b;
        font-size: 12px;
        line-height: 1.55;
        font-weight: 700;
        margin: 5px 0 0;
        transition: color .2s;
    }

    .latest-news-item:hover h6 {
        color: var(--green);
    }

    /* CONTACT CARD */

    .contact-card {
        position: relative;
        overflow: hidden;
        margin-top: 20px;
        padding: 25px;
        border-radius: 17px;
        background: linear-gradient(140deg, #10472e, #16834a);
        color: white;
        box-shadow: 0 12px 25px rgba(16, 100, 58, .13);
    }

    .contact-card::after {
        content: "";
        position: absolute;
        width: 140px;
        height: 140px;
        border: 25px solid rgba(255, 255, 255, .07);
        border-radius: 50%;
        right: -55px;
        bottom: -70px;
        pointer-events: none;
    }

    .contact-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .15);
        border-radius: 12px;
        font-size: 20px;
        margin-bottom: 17px;
    }

    .contact-eyebrow {
        font-size: 9px;
        letter-spacing: 1.5px;
        font-weight: 800;
        opacity: .75;
    }

    .contact-card h4 {
        font-size: 17px;
        line-height: 1.5;
        font-weight: 800;
        margin: 8px 0;
    }

    .contact-card p {
        color: rgba(255, 255, 255, .83);
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 17px;
    }

    .contact-card a {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        padding: 9px 14px;
        background: white;
        color: var(--green-dark);
        border-radius: 9px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .2s ease;
    }

    .contact-card a:hover {
        background: #e9f5ec;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {
        .news-sidebar {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .detail-hero {
            padding: 35px 0 42px;
        }

        .hero-content h1 {
            font-size: 27px;
        }

        .hero-meta {
            gap: 10px 15px;
        }

        .detail-section {
            padding: 25px 0 45px;
        }

        .article-cover {
            height: 250px;
        }

        .article-body {
            padding: 24px 21px;
        }

        .article-body h2 {
            font-size: 21px;
        }

        .article-content {
            font-size: 14px;
        }

        .comment-card {
            padding: 22px 18px;
        }

        .comment-heading h3 {
            font-size: 20px;
        }

        .comment-form-user {
            gap: 10px;
        }

        .comment-form-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .comment-form-footer .btn-comment {
            width: 100%;
        }

        .login-box {
            padding: 17px;
            gap: 12px;
        }

        .sidebar-card {
            padding: 20px;
        }
    }

    @media (max-width: 420px) {
        .comment-heading {
            align-items: flex-start;
        }

        .comment-count {
            width: 43px;
            height: 43px;
            font-size: 14px;
        }

        .user-avatar,
        .comment-avatar {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .share-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@endsection
