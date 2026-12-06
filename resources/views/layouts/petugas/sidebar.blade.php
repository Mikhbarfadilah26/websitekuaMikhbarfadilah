<aside class="app-sidebar kua-sidebar shadow" data-bs-theme="dark">

    {{-- BRAND --}}
    <div class="sidebar-brand">
        <a href="{{ route('petugas.dashboard') }}" class="brand-link">
            <span class="brand-image">
                <img src="{{ asset('foto/landing/7.png') }}"
                    alt="Logo KUA"
                    style="width: 35px; height: 35px; object-fit: contain; background: #fff; padding: 3px;"
                    class="rounded">
            </span>

            <span class="brand-text fw-semibold">
                PETUGAS KUA
            </span>
        </a>
    </div>

    {{-- SIDEBAR MENU --}}
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu">

                {{-- BERANDA --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.dashboard') }}"
                        class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-house-door-fill"></i>
                        <p>Beranda</p>
                    </a>
                </li>

                {{-- KELOLA DATA --}}
                <li class="nav-header">KELOLA DATA</li>

                <li class="nav-item">
                    <a href="{{ route('petugas.berita.index') }}"
                        class="nav-link {{ request()->routeIs('petugas.berita.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-newspaper"></i>
                        <p>Kelola Berita</p>
                    </a>
                </li>

                {{-- KOMENTAR BERITA --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.komentar.index') }}"
                        class="nav-link {{ request()->routeIs('petugas.komentar*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-chat-left-text-fill"></i>
                        <p>Komentar Berita</p>

                        @php
                        try {
                        $jumlahKomentarBelumDibalas = \App\Models\KomentarBerita::whereNull('tanggapan')->count();
                        } catch (\Throwable $e) {
                        $jumlahKomentarBelumDibalas = 0;
                        }
                        @endphp

                        @if($jumlahKomentarBelumDibalas > 0)
                        <span class="badge bg-danger rounded-pill ms-auto">
                            {{ $jumlahKomentarBelumDibalas }}
                        </span>
                        @endif
                    </a>
                </li>

                {{-- KELOLA MASYARAKAT --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.masyarakat.index') }}" class="nav-link {{ request()->routeIs('petugas.masyarakat*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Kelola Masyarakat</p>
                    </a>
                </li>

                {{-- KELOLA PERMOHONAN --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.permohonan.index') }}"
                        class="nav-link {{ request()->routeIs('petugas.permohonan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-text-fill"></i>
                        <p>Kelola Permohonan</p>

                        @if(isset($totalPermohonan) && $totalPermohonan > 0)
                        <span class="badge bg-success rounded-pill ms-auto">
                            {{ $totalPermohonan }}
                        </span>
                        @endif
                    </a>
                </li>

                {{-- LAYANAN --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.layanan.index') }}"
                        class="nav-link {{ request()->routeIs('petugas.layanan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-grid-fill"></i>
                        <p>Kelola Layanan</p>
                    </a>
                </li>

                {{-- PERSYARATAN --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.persyaratan.index') }}" class="nav-link {{ request()->routeIs('petugas.persyaratan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-card-checklist"></i>
                        <p>Kelola Persyaratan</p>
                    </a>
                </li>

                {{-- PELAYANAN --}}
                <li class="nav-header">PELAYANAN</li>

                {{-- PERTANYAAN (SARAN & PENGADUAN) --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.saran.index') }}"
                        class="nav-link {{ request()->routeIs('petugas.saran*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-chat-dots-fill"></i>
                        <p>Saran & Pengaduan</p>

                        @php
                        try {
                        $jumlahSaran = \App\Models\Saran::where('status', 'baru')->count();
                        } catch (\Throwable $e) {
                        $jumlahSaran = 0;
                        }
                        @endphp

                        @if($jumlahSaran > 0)
                        <span class="badge bg-danger rounded-pill ms-auto">
                            {{ $jumlahSaran }}
                        </span>
                        @endif
                    </a>
                </li>

                {{-- LAPORAN --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.laporan.index') }}" class="nav-link {{ request()->routeIs('petugas.laporan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bar-chart-fill"></i>
                        <p>Laporan</p>
                    </a>
                </li>

                {{-- SISTEM --}}
                <li class="nav-header">SISTEM</li>

                {{-- AKUN SAYA --}}
                <li class="nav-item">
                    <a href="{{ route('petugas.profil.index') }}" class="nav-link {{ request()->routeIs('petugas.profil*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-circle"></i>
                        <p>Akun Saya</p>
                    </a>
                </li>

                {{-- LOGOUT --}}
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Logout</p>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>

</aside>