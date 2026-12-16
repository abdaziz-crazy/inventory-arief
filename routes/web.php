<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Middleware\IdleTimeout;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\Wajib2FA;
use App\Http\Controllers\PasswordResetController;
use App\Http\Middleware\BatasiIpPortal;

Route::redirect('/', '/dashboard');
Route::view('/terms', 'terms')->name('terms');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    $pathSuper = trim(config('kios.portal_paths.super_admin', 'superadmin'), '/');
    $pathAdmin = trim(config('kios.portal_paths.admin', 'admin'), '/');
    Route::get("/{$pathSuper}/login", [AuthController::class, 'showLogin'])
        ->middleware(BatasiIpPortal::class)->name('login.superadmin');
    Route::post("/{$pathSuper}/login", [AuthController::class, 'login'])
        ->middleware(BatasiIpPortal::class)->name('login.superadmin.attempt');
    Route::get("/{$pathAdmin}/login", [AuthController::class, 'showLogin'])
        ->middleware(BatasiIpPortal::class)->name('login.admin');
    Route::post("/{$pathAdmin}/login", [AuthController::class, 'login'])
        ->middleware(BatasiIpPortal::class)->name('login.admin.attempt');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,10')
        ->name('register.store');
    Route::get('/two-factor/challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor/challenge', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:20,1')->name('two-factor.verify');
    Route::post('/two-factor/kirim-ulang', [TwoFactorController::class, 'kirimUlang'])
        ->middleware('throttle:5,1')->name('two-factor.kirim-ulang');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:10,1')->name('password.update');
});

Route::middleware(['auth', IdleTimeout::class, Wajib2FA::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/sesi/ping', [AuthController::class, 'ping'])->middleware('throttle:30,1')->name('sesi.ping');
    Route::get('/two-factor', [TwoFactorController::class, 'index'])->name('two-factor.index');
    Route::post('/two-factor/confirm', [TwoFactorController::class, 'confirm'])->middleware('throttle:10,1')->name('two-factor.confirm');
    Route::post('/two-factor/email/kirim', [TwoFactorController::class, 'kirimSetup'])
        ->middleware('throttle:3,1')->name('two-factor.email.kirim');
    Route::post('/two-factor/recovery', [TwoFactorController::class, 'recovery'])->middleware('throttle:5,1')->name('two-factor.recovery');
    Route::delete('/two-factor', [TwoFactorController::class, 'disable'])->middleware('throttle:5,1')->name('two-factor.disable');
    Route::get('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::post('/pesanan/{pesanan}/bukti', [PesananController::class, 'unggahBukti'])
        ->middleware('throttle:5,1')->name('pesanan.bukti.unggah');
    Route::get('/pesanan/{pesanan}/bukti', [PesananController::class, 'lihatBukti'])->name('pesanan.bukti');

    // ---- Semua role (user, admin, super admin) ----
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    // ---- Pesanan: User melihat miliknya, Admin melihat semua ----
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
        ->middleware('throttle:10,1')
        ->name('pesanan.batal');

    // ---- Hanya role User: belanja ----
    Route::middleware(RoleMiddleware::class . ':user')->group(function () {
        Route::get('/belanja', [BelanjaController::class, 'index'])->name('belanja.index');
        Route::post('/belanja/{barang}/beli', [BelanjaController::class, 'beli'])
            ->middleware('throttle:10,1')
            ->name('belanja.beli');
    });

    // ---- Admin & Super Admin: kelola barang, kategori, ekspor laporan ----
    Route::middleware(RoleMiddleware::class . ':admin,super_admin')->group(function () {
        Route::resource('barang', BarangController::class)->except(['index', 'show']);
        Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'destroy']);
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::patch('/pesanan/{pesanan}/selesai', [PesananController::class, 'selesai'])
            ->middleware('throttle:10,1')
            ->name('pesanan.selesai');
        Route::get('/barang-terhapus', [BarangController::class, 'terhapus'])->name('barang.terhapus');
        Route::patch('/barang-terhapus/{id}/pulihkan', [BarangController::class, 'pulihkan'])->name('barang.pulihkan');
        Route::patch('/pesanan/{pesanan}/konfirmasi-bayar', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
        Route::patch('/pesanan/{pesanan}/tolak-bayar', [PesananController::class, 'tolak'])->name('pesanan.tolak');
    });

    // ---- Hanya Super Admin: kelola pengguna ----
    Route::middleware(RoleMiddleware::class . ':super_admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users-terhapus', [UserController::class, 'terhapus'])->name('users.terhapus');
        Route::patch('/users-terhapus/{id}/pulihkan', [UserController::class, 'pulihkan'])->name('users.pulihkan');
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');
    });
});
