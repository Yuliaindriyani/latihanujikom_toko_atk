<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return redirect('/login');
});

// === LOGIN & LOGOUT ===
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');           // Halaman login
    Route::post('/login', 'actionLogin')->name('login');  // Proses login
    Route::post('/logout', 'actionLogout')->name('logout'); // Logout
});

// === ROUTE YANG HANYA BISA DIAKSES SETELAH LOGIN ===
Route::middleware('auth')->group(function () {

    // === Dashboard ===
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // === Kasir ===
    Route::controller(KasirController::class)->group(function () {
        Route::get('/kasir', 'index')->name('kasir.index');
        Route::get('/kasir/tambah', 'create')->name('kasir.create');
        Route::post('/kasir/simpan', 'store')->name('kasir.store');
        Route::get('/kasir/edit/{id}', 'edit')->name('kasir.edit');
        Route::put('/kasir/update/{id}', 'update')->name('kasir.update');
        Route::delete('/kasir/hapus/{id}', 'destroy')->name('kasir.destroy');
    });

    // === Barang ===
    Route::controller(BarangController::class)->group(function () {
        Route::get('/barang', 'index')->name('barang.index');
        Route::get('/barang/tambah', 'create')->name('barang.create');
        Route::post('/barang/simpan', 'store')->name('barang.store');
        Route::get('/barang/edit/{id}', 'edit')->name('barang.edit');
        Route::put('/barang/update/{id}', 'update')->name('barang.update');
        Route::delete('/barang/hapus/{id}', 'destroy')->name('barang.destroy');
        Route::get('/get-barang/{id}', 'getBarang')->name('barang.get');

    });

    // === Pelanggan ===
    Route::controller(PelangganController::class)->group(function () {
        Route::get('/pelanggan', 'index')->name('pelanggan.index');
        Route::get('/pelanggan/tambah', 'create')->name('pelanggan.create');
        Route::post('/pelanggan/simpan', 'store')->name('pelanggan.store');
        Route::get('/pelanggan/edit/{id}', 'edit')->name('pelanggan.edit');
        Route::put('/pelanggan/update/{id}', 'update')->name('pelanggan.update');
        Route::delete('/pelanggan/hapus/{id}', 'destroy')->name('pelanggan.destroy');
    });

    // === Penjualan ===
    Route::controller(PenjualanController::class)->group(function () {
        Route::get('/penjualan', 'index')->name('penjualan.index');
        Route::get('/penjualan/tambah', 'create')->name('penjualan.create');
        Route::post('/penjualan/simpan', 'store')->name('penjualan.store');
        Route::get('/penjualan/edit/{id}', 'edit')->name('penjualan.edit');
        Route::put('/penjualan/update/{id}', 'update')->name('penjualan.update');
        Route::delete('/penjualan/hapus/{id}', 'destroy')->name('penjualan.destroy');
        Route::get('penjualan/cetak/{id}', 'cetak')->name('penjualan.cetak');
    });

    // === Detail Penjualan ===
    Route::controller(DetailPenjualanController::class)->group(function () {
        Route::get('/detail_penjualan', 'index')->name('detail_penjualan.index');
        Route::get('/detail_penjualan/tambah', 'create')->name('detail_penjualan.create');
        Route::post('/detail_penjualan/simpan', 'store')->name('detail_penjualan.store');
        Route::get('/detail_penjualan/edit/{id}', 'edit')->name('detail_penjualan.edit');
        Route::put('/detail_penjualan/update/{id}', 'update')->name('detail_penjualan.update');
        Route::delete('/detail_penjualan/hapus/{id}', 'destroy')->name('detail_penjualan.destroy');
    });
});
