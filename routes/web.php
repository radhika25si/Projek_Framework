<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BerandaController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('beranda', [BerandaController::class, 'index']);

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

