<?php

use App\Http\Controllers\WarungController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('kasir.index') : redirect()->route('login');
});

// Autentikasi, Daftar Akun & Lupa Password
Route::get('/login', [WarungController::class, 'showLogin'])->name('login');
Route::post('/login', [WarungController::class, 'login'])->name('login.post');
Route::post('/logout', [WarungController::class, 'logout'])->name('logout');

Route::get('/register', [WarungController::class, 'showRegister'])->name('register');
Route::post('/register', [WarungController::class, 'register'])->name('register.post');

Route::get('/lupa-password', [WarungController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-password', [WarungController::class, 'resetPassword'])->name('password.update');

// Area Terproteksi Pemilik Warung
Route::middleware('auth')->group(function () {
    Route::get('/kasir', [WarungController::class, 'kasir'])->name('kasir.index');
    Route::post('/kasir/checkout', [WarungController::class, 'checkout'])->name('kasir.checkout');

    Route::get('/barang', [WarungController::class, 'barang'])->name('barang.index');
    Route::post('/barang', [WarungController::class, 'storeBarang'])->name('barang.store');
    Route::post('/barang/{product}/restock', [WarungController::class, 'restockBarang'])->name('barang.restock');

    Route::get('/analitik', [WarungController::class, 'analitik'])->name('analitik.index');

    Route::get('/laporan', [WarungController::class, 'laporan'])->name('laporan.index');
    Route::post('/laporan/expense', [WarungController::class, 'storeExpense'])->name('laporan.expense');
});