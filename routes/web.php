<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelayananController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SyncController;
use Illuminate\Support\Facades\Route;

// Autentikasi (rate limit 5 percobaan per menit untuk mencegah brute force)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

// Semua rute aplikasi membutuhkan login (Admin & Kader punya akses sama ke data operasional)
Route::middleware(['auth', 'role:admin,kader'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [AuthController::class, 'profil'])->name('profil');
    Route::put('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Peserta & Arsip Nonaktif
    Route::get('/peserta-arsip', [PesertaController::class, 'arsip'])->name('peserta.arsip');
    Route::patch('/peserta-arsip/{id}/restore', [PesertaController::class, 'restore'])->name('peserta.restore');
    Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta']);
    Route::post('/peserta/{peserta}/kehamilan', [PesertaController::class, 'storeKehamilan'])->name('peserta.kehamilan.store');

    // Manajemen Pemeriksaan & Kunjungan
    Route::get('/pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
    Route::get('/pemeriksaan/tambah', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
    Route::post('/pemeriksaan', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');

    // Manajemen Pelayanan
    Route::get('/pelayanan', [PelayananController::class, 'index'])->name('pelayanan.index');
    Route::post('/pelayanan/imunisasi', [PelayananController::class, 'storeImunisasi'])->name('pelayanan.imunisasi.store');
    Route::post('/pelayanan/vitamin', [PelayananController::class, 'storeVitamin'])->name('pelayanan.vitamin.store');
    Route::post('/pelayanan/pmt', [PelayananController::class, 'storePmt'])->name('pelayanan.pmt.store');
    Route::post('/pelayanan/penyuluhan', [PelayananController::class, 'storePenyuluhan'])->name('pelayanan.penyuluhan.store');
    Route::post('/pelayanan/rujukan', [PelayananController::class, 'storeRujukan'])->name('pelayanan.rujukan.store');
    Route::patch('/pelayanan/rujukan/{rujukan}', [PelayananController::class, 'updateStatusRujukan'])->name('pelayanan.rujukan.update');

    // Manajemen Kegiatan Posyandu
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/{kegiatan}', [KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::put('/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::post('/kegiatan/{kegiatan}/hadir-peserta', [KegiatanController::class, 'storeKehadiranPeserta'])->name('kegiatan.hadir_peserta');
    Route::post('/kegiatan/{kegiatan}/hadir-kader', [KegiatanController::class, 'storeKehadiranKader'])->name('kegiatan.hadir_kader');

    // Laporan & Ekspor PDF / Excel (CSV UTF-8 BOM)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    // Offline PWA & API Sinkronisasi (Session-authenticated)
    Route::view('/offline-input', 'offline.index')->name('offline.index');
    Route::prefix('api/sync')->group(function () {
        Route::get('/status', [SyncController::class, 'status'])->name('sync.status');
        Route::get('/master', [SyncController::class, 'master'])->name('sync.master');
        Route::post('/push', [SyncController::class, 'push'])->name('sync.push');
    });

    // Khusus Admin: Manajemen Akun, Audit Log & Log Sinkronisasi
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::patch('/pengguna/{pengguna}/toggle', [PenggunaController::class, 'toggleAktif'])->name('pengguna.toggle');
        Route::get('/audit-log', [PenggunaController::class, 'auditLog'])->name('audit.index');
        Route::get('/sinkronisasi-log', [PenggunaController::class, 'sinkronisasiLog'])->name('sinkronisasi.index');
    });
});
