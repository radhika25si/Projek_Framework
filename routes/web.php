<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriArtikelController;

// Route Tampilan Guest (Soal 1)
Route::get('/', function () {
    return view('guest.beranda');
})->name('beranda');

Route::get('beranda', function () {
    return view('guest.beranda');
});

Route::get('/auth', function () {
    return view('guest.login');
})->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', function () {
    return view('guest.register');
})->name('register');
Route::post('/register', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
})->name('register.submit');

Route::view('/soal-3', 'guest.soal3-errors')->name('soal3.errors');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('pelanggan', PelangganController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('produk', ProdukController::class);
Route::resource('user', UserController::class);

// Eksplorasi Eloquent ORM & Query Builder (Tugas Mandiri)
Route::resource('artikel', ArtikelController::class); // CRUD 1: Eloquent ORM
Route::resource('kategori-artikel', KategoriArtikelController::class); // CRUD 2: Query Builder
