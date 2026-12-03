<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog-barang', [DashboardController::class, 'katalog_barang'])->name('katalog_barang');
    Route::patch('/tanaman/{tanaman}', [DashboardController::class, 'updateTanaman'])->name('tanaman.update');
    Route::delete('/tanaman/{tanaman}', [DashboardController::class, 'destroyTanaman'])->name('tanaman.destroy');
    Route::get('/transaksi-harian', [DashboardController::class, 'transaksi_harian'])->name('transaksi_harian');
    Route::post('/transaksi-harian', [DashboardController::class, 'storeTransaksi'])->name('transaksi_harian.store');
    Route::post('/tanaman', [DashboardController::class, 'storeTanaman'])->name('tanaman.store');
    Route::get('/stok', [DashboardController::class, 'stok'])->name('stok');
    Route::get('/pengaturan', [DashboardController::class, 'pengaturan'])->name('pengaturan');
    Route::put('/pengaturan/password', [DashboardController::class, 'updatePassword'])->name('pengaturan.password.update');
});
