<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InspeksiController;
use App\Http\Controllers\LaporanController;

// ================================
// HALAMAN UTAMA → WIZARD
// ================================
Route::get('/', [InspeksiController::class, 'wizard'])
    ->name('home');

// ================================
// DASHBOARD INSPEKSI
// ================================
Route::get('/inspeksi/dashboard', [InspeksiController::class, 'dashboard'])
    ->name('inspeksi.dashboard');

// ================================
// INSPEKSI & MASTER DATA
// ================================
Route::prefix('inspeksi')->group(function () {

    // ✅ WIZARD (SATU SAJA YANG PAKAI NAME)
    Route::get('/wizard', [InspeksiController::class, 'wizard'])
        ->name('inspeksi.wizard');

    // MASTER DATA
    Route::post('/master/{type}', [InspeksiController::class, 'storeMasterData'])
        ->where('type', 'kategori|uraian|suburaian')
        ->name('master.store');

    // SIMPAN INSPEKSI
    Route::post('/store-inspeksi', [InspeksiController::class, 'storeInspeksi'])
        ->name('inspeksi.store');

    // HASIL
    Route::get('/hasil/{id}', [InspeksiController::class, 'hasil'])
        ->name('inspeksi.hasil');

    // CETAK PDF
    Route::get('/cetak/{id}', [InspeksiController::class, 'cetak'])
        ->name('inspeksi.cetak');
});

// ================================
// LAPORAN
// ================================
Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');