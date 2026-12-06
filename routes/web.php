<?php

use Illuminate\Support\Facades\Route;

// =====================================================
// CONTROLLERS LANDING & PUBLIC
// =====================================================
use App\Http\Controllers\Landing\ControllerLanding;
use App\Http\Controllers\Landing\ControllerLayanan;
use App\Http\Controllers\Landing\ControllerKomentarBerita as LandingKomentarBerita;

// =====================================================
// CONTROLLERS AUTH
// =====================================================
use App\Http\Controllers\Auth\ControllerAuthUser;
use App\Http\Controllers\Auth\ControllerRegisterUser;
use App\Http\Controllers\Auth\ControllerAuthMasyarakat;

// =====================================================
// CONTROLLERS DASHBOARD
// =====================================================
use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardmasyarakat;
use App\Http\Controllers\Petugas\DashboardPetugasController;

// =====================================================
// CONTROLLERS MASYARAKAT
// =====================================================
use App\Http\Controllers\Masyarakat\ControllerProfilMasyarakat;
use App\Http\Controllers\Masyarakat\ControllerBeritaMasyarakat;
use App\Http\Controllers\Masyarakat\ControllerPermohonan;
use App\Http\Controllers\Masyarakat\ControllerTanyaMasyarakat;

// =====================================================
// CONTROLLERS ADMIN
// =====================================================
use App\Http\Controllers\Admin\ControllerAkun;
use App\Http\Controllers\Admin\ControllerAdmin;
use App\Http\Controllers\Admin\ControllerMasyarakat as AdminControllerMasyarakat;
use App\Http\Controllers\Admin\ControllerBerita;
use App\Http\Controllers\Admin\ControllerLayanan as AdminControllerLayanan;
use App\Http\Controllers\Admin\ControllerLaporan;
use App\Http\Controllers\Admin\ControllerPersyaratan;
use App\Http\Controllers\Admin\ControllerSaran;
use App\Http\Controllers\Admin\ControllerPermohonan as AdminControllerPermohonan;
use App\Http\Controllers\Admin\ControllerKomentarBerita as AdminKomentarBerita;

// =====================================================
// CONTROLLERS PETUGAS
// =====================================================
use App\Http\Controllers\Petugas\ControllerBeritaPetugas;
use App\Http\Controllers\Petugas\ControllerProfilePetugas;
use App\Http\Controllers\Petugas\ControllerLayananPetugas;
use App\Http\Controllers\Petugas\ControllerPersyaratanPetugas;
use App\Http\Controllers\Petugas\ControllerPermohonanPetugas;
use App\Http\Controllers\Petugas\ControllerMasyarakatPetugas;
use App\Http\Controllers\Petugas\ControllerSaranPetugas;
use App\Http\Controllers\Petugas\ControllerKomentarBeritaPetugas;
use App\Http\Controllers\Petugas\ControllerLaporanPetugas;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// =====================================================
// 1. LANDING / HALAMAN UTAMA PUBLIK
// =====================================================
Route::get('/', [ControllerLanding::class, 'index'])->name('landing');
Route::get('/beranda', [ControllerLanding::class, 'index'])->name('landing.beranda');

Route::get('/layanan', [ControllerLanding::class, 'layanan'])->name('landing.layanan');
Route::get('/layanan/{id}', [ControllerLayanan::class, 'show'])->name('layanan.show');

Route::get('/persyaratan', [ControllerLanding::class, 'persyaratan'])->name('landing.persyaratan');

Route::get('/tentang', [ControllerLanding::class, 'tentang'])->name('landing.tentang');
Route::get('/visi-misi', [ControllerLanding::class, 'visimisi'])->name('landing.visimisi');
Route::view('/sejarah', 'landing.sejarah')->name('landing.sejarah');
Route::view('/struktur-organisasi', 'landing.struktur-organisasi')->name('landing.struktur-organisasi');

Route::get('/berita', [ControllerLanding::class, 'berita'])->name('landing.berita');
Route::get('/berita/{slug}', [ControllerLanding::class, 'detailBerita'])->name('berita.detail');

Route::post('/berita/{slug}/komentar', [LandingKomentarBerita::class, 'store'])
    ->middleware('auth:masyarakat')
    ->name('berita.komentar.store');

Route::get('/kontak', [ControllerLanding::class, 'kontak'])->name('landing.kontak');
Route::get('/pencarian', [ControllerLanding::class, 'pencarian'])->name('landing.pencarian');


// =====================================================
// 2. AUTHENTICATION (ADMIN & PETUGAS)
// =====================================================
Route::get('/login', [ControllerAuthUser::class, 'index'])->name('login');
Route::post('/login', [ControllerAuthUser::class, 'login'])->name('login.proses');

Route::get('/register', [ControllerRegisterUser::class, 'index'])->name('register');
Route::post('/register', [ControllerRegisterUser::class, 'register'])->name('register.proses');

Route::post('/logout', [ControllerAuthUser::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout');


// =====================================================
// 3. AUTHENTICATION (MASYARAKAT)
// =====================================================
Route::get('/masyarakat/login', fn() => view('masyarakat.auth.login'))->name('masyarakat.login');
Route::post('/masyarakat/login', [ControllerAuthMasyarakat::class, 'prosesLogin'])->name('masyarakat.login.proses');
Route::post('/masyarakat/logout', [ControllerAuthMasyarakat::class, 'logout'])
    ->middleware('auth:masyarakat')
    ->name('masyarakat.logout');


// =====================================================
// 4. ROUTE PETUGAS (GUARD WEB - ROLE PETUGAS)
// =====================================================
Route::middleware(['auth:web'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardPetugasController::class, 'index'])->name('dashboard');

    Route::resource('/berita', ControllerBeritaPetugas::class)
        ->except(['show'])
        ->parameters(['berita' => 'id']);

    Route::get('/profil', [ControllerProfilePetugas::class, 'index'])->name('profil.index');
    Route::put('/profil/update', [ControllerProfilePetugas::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [ControllerProfilePetugas::class, 'updatePassword'])->name('profil.password');

    Route::resource('layanan', ControllerLayananPetugas::class);
    Route::resource('persyaratan', ControllerPersyaratanPetugas::class);

    // =====================================================
    // PERMOHONAN PETUGAS
    // =====================================================
    Route::get('/permohonan', [ControllerPermohonanPetugas::class, 'index'])->name('permohonan.index');
    Route::patch('/permohonan/{id}/status', [ControllerPermohonanPetugas::class, 'updateStatus'])->name('permohonan.status');
    Route::delete('/permohonan/{id}', [ControllerPermohonanPetugas::class, 'destroy'])->name('permohonan.destroy');

    Route::resource('masyarakat', ControllerMasyarakatPetugas::class);
    Route::patch('masyarakat/{masyarakat}/setujui', [ControllerMasyarakatPetugas::class, 'setujui'])->name('masyarakat.setujui');
    Route::patch('masyarakat/{masyarakat}/tolak', [ControllerMasyarakatPetugas::class, 'tolak'])->name('masyarakat.tolak');
    Route::get('/saran', [ControllerSaranPetugas::class, 'index'])->name('saran.index');
    Route::get('/saran/{id}', [ControllerSaranPetugas::class, 'show'])->name('saran.show');
    Route::post('/saran/{id}/balas', [ControllerSaranPetugas::class, 'balas'])->name('saran.balas');
    Route::delete('/saran/{id}', [ControllerSaranPetugas::class, 'destroy'])->name('saran.destroy');
    
    // KOMENTAR BERITA PETUGAS
    Route::get('/komentar-berita', [ControllerKomentarBeritaPetugas::class, 'index'])->name('komentar.index');
    Route::put('/komentar-berita/{id}/balas', [ControllerKomentarBeritaPetugas::class, 'balas'])->name('komentar.balas');
    Route::delete('/komentar-berita/{id}', [ControllerKomentarBeritaPetugas::class, 'destroy'])->name('komentar.destroy');
    
    Route::get('/laporan', [ControllerLaporanPetugas::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [ControllerLaporanPetugas::class, 'cetak'])->name('laporan.cetak');
});


// =====================================================
// 5. ROUTE ADMIN (GUARD WEB - ROLE ADMIN)
// =====================================================
Route::middleware(['auth:web'])->group(function () {

    // Dashboard & Profil Admin
    Route::get('/admin/dashboard', [ControllerDashboardAdmin::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/akun', [ControllerAkun::class, 'index'])->name('admin.akun.index');
    Route::put('/admin/akun', [ControllerAkun::class, 'update'])->name('admin.akun.update');

    // Laporan & Cetak Laporan Resmi Admin
    Route::get('/admin/laporan', [ControllerLaporan::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/cetak', [ControllerLaporan::class, 'cetak'])->name('admin.laporan.cetak');

    // Grup Prefix Admin
    Route::prefix('admin')->name('admin.')->group(function () {

        // CRUD Admin/Petugas Internal
        Route::resource('akun-admin', ControllerAdmin::class)
            ->parameters(['akun-admin' => 'id'])
            ->names([
                'index'   => 'admin.index',
                'create'  => 'admin.create',
                'store'   => 'admin.store',
                'edit'    => 'admin.edit',
                'update'  => 'admin.update',
                'destroy' => 'admin.destroy',
            ])
            ->except(['show']);

        // CRUD Berita, Layanan, Persyaratan Admin
        Route::resource('berita', ControllerBerita::class)->except(['show']);
        Route::resource('layanan', AdminControllerLayanan::class)->except(['show']);
        Route::resource('persyaratan', ControllerPersyaratan::class)->except(['show']);

        // Komentar Berita
        Route::get('/komentar-berita', [AdminKomentarBerita::class, 'index'])->name('komentar.index');
        Route::put('/komentar-berita/{id}/balas', [AdminKomentarBerita::class, 'balas'])->name('komentar.balas');
        Route::delete('/komentar-berita/{id}', [AdminKomentarBerita::class, 'destroy'])->name('komentar.destroy');

        // Permohonan Admin
        Route::get('/permohonan', [AdminControllerPermohonan::class, 'index'])->name('permohonan.index');
        Route::patch('/permohonan/{id}/status', [AdminControllerPermohonan::class, 'updateStatus'])->name('permohonan.status');
        Route::delete('/permohonan/{id}', [AdminControllerPermohonan::class, 'destroy'])->name('permohonan.destroy');

        // Kelola Masyarakat oleh Admin
        Route::resource('masyarakat', AdminControllerMasyarakat::class);
        Route::patch('masyarakat/{masyarakat}/setujui', [AdminControllerMasyarakat::class, 'setujui'])->name('masyarakat.setujui');
        Route::patch('masyarakat/{masyarakat}/tolak', [AdminControllerMasyarakat::class, 'tolak'])->name('masyarakat.tolak');

        // Saran Masyarakat
        Route::get('/saran', [ControllerSaran::class, 'index'])->name('saran.index');
        Route::get('/saran/{id}', [ControllerSaran::class, 'show'])->name('saran.show');
        Route::post('/saran/{id}/balas', [ControllerSaran::class, 'balas'])->name('saran.balas');
        Route::delete('/saran/{id}', [ControllerSaran::class, 'destroy'])->name('saran.destroy');
    });
});


// =====================================================
// 6. ROUTE MASYARAKAT (GUARD MASYARAKAT)
// =====================================================
Route::middleware(['auth:masyarakat'])->group(function () {

    Route::get('/masyarakat/dashboard', [ControllerDashboardmasyarakat::class, 'index'])->name('masyarakat.dashboard');

    // Profil Masyarakat
    Route::get('/profil', [ControllerProfilMasyarakat::class, 'index'])->name('masyarakat.profil');
    Route::put('/profil', [ControllerProfilMasyarakat::class, 'update'])->name('masyarakat.profil.update');
    Route::put('/profil/password', [ControllerProfilMasyarakat::class, 'password'])->name('masyarakat.profil.password');

    // Berita Masyarakat
    Route::get('/masyarakat/berita', [ControllerBeritaMasyarakat::class, 'index'])->name('masyarakat.berita');
    Route::get('/masyarakat/berita/{slug}', [ControllerBeritaMasyarakat::class, 'show'])->name('masyarakat.berita.show');

    // Permohonan Masyarakat
    Route::get('/masyarakat/permohonan', [ControllerPermohonan::class, 'index'])->name('masyarakat.permohonan.index');
    Route::get('/masyarakat/permohonan/create', [ControllerPermohonan::class, 'create'])->name('masyarakat.permohonan.create');
    Route::post('/masyarakat/permohonan', [ControllerPermohonan::class, 'store'])->name('masyarakat.permohonan.store');
    Route::get('/masyarakat/permohonan/{id}/edit', [ControllerPermohonan::class, 'edit'])->whereNumber('id')->name('masyarakat.permohonan.edit');
    Route::put('/masyarakat/permohonan/{id}', [ControllerPermohonan::class, 'update'])->whereNumber('id')->name('masyarakat.permohonan.update');
    Route::delete('/masyarakat/permohonan/{id}', [ControllerPermohonan::class, 'destroy'])->whereNumber('id')->name('masyarakat.permohonan.destroy');

    // Riwayat Permohonan
    Route::get('/masyarakat/riwayat', [ControllerPermohonan::class, 'riwayat'])->name('masyarakat.riwayat');

    // Tanya Admin
    Route::get('/masyarakat/tanya', [ControllerTanyaMasyarakat::class, 'index'])->name('masyarakat.tanya.index');
    Route::post('/masyarakat/tanya', [ControllerTanyaMasyarakat::class, 'store'])->name('masyarakat.tanya.store');
});