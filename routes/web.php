<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKatalogController;
use App\Http\Controllers\AdminKontenController;
use App\Http\Controllers\AdminPengaturanController;
use App\Http\Controllers\AdminPengembalianController;
use App\Http\Controllers\AdminPenggunaController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\KetersediaanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfilController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Katalog, Pencarian & Bantuan Publik (KF02, KF03, KF08)
Route::get('/', [KatalogController::class, 'home'])->name('home');
Route::get('/produk', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/kategori/{slug}', [KatalogController::class, 'direktori'])->name('katalog.direktori');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('katalog.show');
Route::get('/produk/{produk}/cek-ketersediaan', [KetersediaanController::class, 'cek'])->name('katalog.cek-ketersediaan');
Route::post('/mode-teks', [KatalogController::class, 'toggleModeTeks'])->name('mode-teks.toggle');
Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');

// Keranjang Publik/Penyewa (KF04)
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::delete('/keranjang/{key}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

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

// Area Penyewa (KF01.j, KF04, KF05)
Route::middleware(['auth', 'role:penyewa'])->prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('/dashboard', fn () => view('penyewa.dashboard'))->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/ubah-kritis', [ProfilController::class, 'requestCriticalChange'])->name('profil.kritis');

    Route::post('/checkout', [PesananController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');

    Route::post('/pesanan/{pesanan}/bayar', [PembayaranController::class, 'buat'])->name('pembayaran.buat');
    Route::post('/pembayaran/{pembayaran}/simulasi', [PembayaranController::class, 'simulasiBayar'])->name('pembayaran.simulasi');
});

// Area Admin (KF01.j, KF05, KF06, KF07, KF08)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan/csv', [AdminDashboardController::class, 'exportCsv'])->name('laporan.csv');

    Route::get('/katalog', [AdminKatalogController::class, 'index'])->name('katalog.index');
    Route::post('/kategori', [AdminKatalogController::class, 'storeKategori'])->name('kategori.store');
    Route::post('/produk', [AdminKatalogController::class, 'storeProduk'])->name('produk.store');
    Route::post('/produk/{produk}/unit', [AdminKatalogController::class, 'storeUnit'])->name('unit.store');

    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{pesanan}', [AdminTransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{pesanan}/verifikasi', [AdminTransaksiController::class, 'verifikasiPembayaran'])->name('transaksi.verifikasi');
    Route::post('/transaksi/{pesanan}/serah-terima', [AdminTransaksiController::class, 'serahTerima'])->name('transaksi.serah-terima');
    Route::post('/transaksi/{pesanan}/pengembalian', [AdminPengembalianController::class, 'proses'])->name('transaksi.pengembalian');
    Route::post('/transaksi/{pesanan}/lunasi-denda', [AdminPengembalianController::class, 'lunasiDenda'])->name('transaksi.lunasi-denda');

    Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna/{user}/toggle', [AdminPenggunaController::class, 'toggleStatus'])->name('pengguna.toggle');
    Route::post('/permintaan/{permintaan}', [AdminPenggunaController::class, 'prosesPermintaan'])->name('permintaan.proses');

    Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/konten', [AdminKontenController::class, 'index'])->name('konten.index');
    Route::post('/pengumuman', [AdminKontenController::class, 'storePengumuman'])->name('pengumuman.store');
    Route::post('/faq', [AdminKontenController::class, 'storeFaq'])->name('faq.store');
});
