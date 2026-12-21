<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriArtikelController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananPelangganController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;

// Halaman Publik / Guest
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/beranda', [BerandaController::class, 'index']);

// Authentication (Login, Register, Lupa Password, Logout)
Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::get('/login', fn () => redirect()->route('login'));
Route::post('/auth', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.reset.submit');

// Laravel Socialite (Google)
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])
    ->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('google.callback');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('auth.logout');

// Profil Pengguna & Update Photo Profile (Single File Upload - semua user login)
Route::middleware(['checkislogin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    // Pemesanan Pelanggan (Keranjang, Checkout 1 Layar, Nota & Pesanan Saya)
    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
    Route::get('/checkout', [CartController::class, 'index'])->name('checkout.index');
    Route::post('/keranjang/tambah/{produk}', [CartController::class, 'add'])->name('keranjang.tambah');
    Route::post('/keranjang/beli/{produk}', [CartController::class, 'buyNow'])->name('keranjang.beli');
    Route::patch('/keranjang/item/{produk}', [CartController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/item/{produk}', [CartController::class, 'remove'])->name('keranjang.hapus');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan-saya', [PesananPelangganController::class, 'index'])->name('pesanan-saya.index');
    Route::get('/pesanan/{pesanan:kode_pesanan}', [PesananPelangganController::class, 'nota'])->name('pesanan.nota');
});

Route::view('/soal-3', 'guest.soal3-errors')->name('soal3.errors');

// Area Admin (Harus login & memiliki role Admin)
Route::middleware(['checkislogin', 'checkrole:Admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
    Route::delete('produk/image/{produkImage}', [ProdukController::class, 'destroyImage'])->name('produk.image.destroy');
    Route::resource('user', UserController::class);

    // Eksplorasi Eloquent ORM & Query Builder
    Route::resource('artikel', ArtikelController::class);
    Route::resource('kategori-artikel', KategoriArtikelController::class);

    // Manajemen Pesanan Admin
    Route::prefix('admin/pesanan')->name('admin.pesanan.')->group(function () {
        Route::get('/', [AdminPesananController::class, 'index'])->name('index');
        Route::get('/{pesanan}', [AdminPesananController::class, 'show'])->name('show');
        Route::patch('/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('status');
        Route::patch('/{pesanan}/pembayaran', [AdminPesananController::class, 'updatePembayaran'])->name('pembayaran');
        Route::patch('/{pesanan}/tanggal', [AdminPesananController::class, 'updateTanggal'])->name('tanggal');
    });
});
