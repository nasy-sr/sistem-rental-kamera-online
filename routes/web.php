<?php

use App\Http\Controllers\AdminKatalogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KetersediaanController;
use App\Http\Controllers\ProfilController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Katalog & Pencarian Publik (KF02, UCB00)
Route::get('/', [KatalogController::class, 'home'])->name('home');
Route::get('/produk', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/kategori/{slug}', [KatalogController::class, 'direktori'])->name('katalog.direktori');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('katalog.show');
Route::get('/produk/{produk}/cek-ketersediaan', [KetersediaanController::class, 'cek'])->name('katalog.cek-ketersediaan');
Route::post('/mode-teks', [KatalogController::class, 'toggleModeTeks'])->name('mode-teks.toggle');

// Guest Auth (KF01)
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verifikasi Email (KF01.e)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', fn () => view('auth.verify-email'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('penyewa.dashboard')->with('success', 'Email berhasil diverifikasi.');
    })->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Tautan verifikasi baru telah dikirim.');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Area Penyewa (KF01.j)
Route::middleware(['auth', 'role:penyewa'])->prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('/dashboard', fn () => view('penyewa.dashboard'))->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/ubah-kritis', [ProfilController::class, 'requestCriticalChange'])->name('profil.kritis');
});

// Area Admin (KF01.j, KF07.b)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::get('/katalog', [AdminKatalogController::class, 'index'])->name('katalog.index');
    Route::post('/kategori', [AdminKatalogController::class, 'storeKategori'])->name('kategori.store');
    Route::post('/produk', [AdminKatalogController::class, 'storeProduk'])->name('produk.store');
    Route::post('/produk/{produk}/unit', [AdminKatalogController::class, 'storeUnit'])->name('unit.store');
});
