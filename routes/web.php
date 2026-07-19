<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KontenController as AdminKonten;
use App\Http\Controllers\Admin\LamaranController as AdminLamaran;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\LogController as AdminLog;
use App\Http\Controllers\Admin\LowonganController as AdminLowongan;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturan;
use App\Http\Controllers\Admin\PerusahaanController as AdminPerusahaan;
use App\Http\Controllers\Admin\SantriController as AdminSantri;
use App\Http\Controllers\Admin\TimAdminController as AdminTim;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\VerifikasiController as AdminVerifikasi;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pelamar\DashboardController as PelamarDashboard;
use App\Http\Controllers\Pelamar\LamaranController;
use App\Http\Controllers\Pelamar\LaporanKontenController;
use App\Http\Controllers\Pelamar\VerifikasiController as PelamarVerifikasi;
use App\Http\Controllers\Perusahaan\DashboardController as PerusahaanDashboard;
use App\Http\Controllers\Perusahaan\LowonganController as PerusahaanLowongan;
use App\Http\Controllers\Shared\NotifikasiController;
use App\Http\Controllers\Shared\PesanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

// --- Guest routes ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // FSD 4.1.1 - Verifikasi OTP setelah registrasi
    Route::get('/register/otp', [OtpController::class, 'create'])->name('otp.create');
    Route::post('/register/otp', [OtpController::class, 'store'])->name('otp.store');
    Route::post('/register/otp/resend', [OtpController::class, 'resend'])->name('otp.resend');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// --- Fitur yang dipakai bersama semua role (login) ---
Route::middleware('auth')->group(function () {
    Route::get('/lowongan', [LamaranController::class, 'browse'])->name('lowongan.browse');
    Route::get('/lowongan/{lowongan}', [LamaranController::class, 'show'])->name('lowongan.show');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'read'])->name('notifikasi.read');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'readAll'])->name('notifikasi.readAll');

    Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::get('/pesan/{user}', [PesanController::class, 'show'])->name('pesan.show');
    Route::post('/pesan/{user}', [PesanController::class, 'store'])->name('pesan.store');
});

// --- Admin ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Manajemen Santri
    Route::get('/santri', [AdminSantri::class, 'index'])->name('santri.index');
    Route::get('/santri/{user}', [AdminSantri::class, 'show'])->name('santri.show');
    Route::patch('/santri/{user}/toggle-suspend', [AdminSantri::class, 'toggleSuspend'])->name('santri.toggleSuspend');

    // Perusahaan
    Route::get('/perusahaan', [AdminPerusahaan::class, 'index'])->name('perusahaan.index');
    Route::get('/perusahaan/{user}', [AdminPerusahaan::class, 'show'])->name('perusahaan.show');
    Route::patch('/perusahaan/{user}/toggle-suspend', [AdminPerusahaan::class, 'toggleSuspend'])->name('perusahaan.toggleSuspend');

    // Lowongan Kerja
    Route::get('/lowongan', [AdminLowongan::class, 'index'])->name('lowongan.index');
    Route::patch('/lowongan/{lowongan}/approve', [AdminLowongan::class, 'approve'])->name('lowongan.approve');
    Route::patch('/lowongan/{lowongan}/reject', [AdminLowongan::class, 'reject'])->name('lowongan.reject');

    // Lamaran
    Route::get('/lamaran', [AdminLamaran::class, 'index'])->name('lamaran.index');

    // Verifikasi Pesantren
    Route::get('/verifikasi', [AdminVerifikasi::class, 'index'])->name('verifikasi.index');
    Route::patch('/verifikasi/{verifikasi}/approve', [AdminVerifikasi::class, 'approve'])->name('verifikasi.approve');
    Route::patch('/verifikasi/{verifikasi}/reject', [AdminVerifikasi::class, 'reject'])->name('verifikasi.reject');

    // Manajemen Konten
    Route::get('/konten', [AdminKonten::class, 'index'])->name('konten.index');
    Route::patch('/konten/{laporan}/tindak', [AdminKonten::class, 'tindak'])->name('konten.tindak');
    Route::patch('/konten/{laporan}/tolak', [AdminKonten::class, 'tolak'])->name('konten.tolak');

    // Laporan
    Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [AdminLaporan::class, 'exportCsv'])->name('laporan.export');

    // Pengaturan
    Route::get('/pengaturan', [AdminPengaturan::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [AdminPengaturan::class, 'update'])->name('pengaturan.update');

    // Tim Admin
    Route::get('/tim', [AdminTim::class, 'index'])->name('tim.index');
    Route::get('/tim/create', [AdminTim::class, 'create'])->name('tim.create');
    Route::post('/tim', [AdminTim::class, 'store'])->name('tim.store');
    Route::delete('/tim/{user}', [AdminTim::class, 'destroy'])->name('tim.destroy');

    // Log Aktivitas
    Route::get('/log', [AdminLog::class, 'index'])->name('log.index');

    // (lama) Manajemen User generik, dipertahankan untuk kompatibilitas
    Route::get('/user', [AdminUser::class, 'index'])->name('user.index');
    Route::patch('/user/{user}/toggle-suspend', [AdminUser::class, 'toggleSuspend'])->name('user.toggleSuspend');
});

// --- Perusahaan ---
Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', [PerusahaanDashboard::class, 'index'])->name('dashboard');

    Route::get('/lowongan/create', [PerusahaanLowongan::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [PerusahaanLowongan::class, 'store'])->name('lowongan.store');
    Route::get('/lowongan/{lowongan}/edit', [PerusahaanLowongan::class, 'edit'])->name('lowongan.edit');
    Route::put('/lowongan/{lowongan}', [PerusahaanLowongan::class, 'update'])->name('lowongan.update');
    Route::patch('/lowongan/{lowongan}/close', [PerusahaanLowongan::class, 'close'])->name('lowongan.close');

    Route::get('/lowongan/{lowongan}/pelamar', [PerusahaanLowongan::class, 'pelamar'])->name('lowongan.pelamar');
    Route::patch('/lowongan/{lowongan}/pelamar/{lamaran}/pilih', [PerusahaanLowongan::class, 'pilihKandidat'])->name('lowongan.pilihKandidat');
});

// --- Pelamar ---
Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/dashboard', [PelamarDashboard::class, 'index'])->name('dashboard');

    Route::post('/lowongan/{lowongan}/apply', [LamaranController::class, 'apply'])->name('lowongan.apply');
    Route::get('/lamaran', [LamaranController::class, 'myApplications'])->name('lamaran.index');
    Route::patch('/lamaran/{lamaran}/withdraw', [LamaranController::class, 'withdraw'])->name('lamaran.withdraw');

    Route::get('/verifikasi', [PelamarVerifikasi::class, 'create'])->name('verifikasi.create');
    Route::post('/verifikasi', [PelamarVerifikasi::class, 'store'])->name('verifikasi.store');

    Route::post('/lowongan/{lowongan}/report', [LaporanKontenController::class, 'store'])->name('konten.report');
});
