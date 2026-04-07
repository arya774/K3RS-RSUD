<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InspeksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MasterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| 🔥 AUTH (LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', fn () => view('auth.login'))
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.attempt');
});

/*
|--------------------------------------------------------------------------
| 🔥 LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| 🔒 SEMUA YANG BUTUH LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [InspeksiController::class, 'dashboard'])
        ->name('dashboard');

    // MASTER DATA
    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/', [MasterController::class, 'index'])->name('index');
    });

    // INSPEKSI
    Route::prefix('inspeksi')->name('inspeksi.')->group(function () {
        Route::get('/dashboard', [InspeksiController::class, 'dashboard'])->name('dashboard');
        Route::get('/wizard', [InspeksiController::class, 'wizard'])->name('wizard');
        Route::post('/master/{type}', [InspeksiController::class, 'storeMasterData'])
            ->where('type', 'kategori|uraian|suburaian')
            ->name('master.store');
        Route::post('/store', [InspeksiController::class, 'storeInspeksi'])->name('store');
        Route::get('/hasil/{id}', [InspeksiController::class, 'hasil'])->name('hasil');
        Route::get('/cetak/{id}', [InspeksiController::class, 'cetak'])->name('cetak');
    });

    // LAPORAN
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
    });

    // PROFILE
    Route::prefix('profile')->name('profile.')->group(function () {

        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');

        // 🔑 UPDATE PASSWORD
        Route::patch('/password', [ProfileController::class, 'updatePassword'])
            ->name('password.update'); // ini route yang dibutuhkan Blade
    });

    // EMAIL VERIFIKASI
    Route::get('/email/verify', fn () => view('auth.verify-email'))
        ->middleware('auth')
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/dashboard');
    })->middleware(['auth', 'signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware(['auth', 'throttle:6,1'])->name('verification.send');
});

// ROUTE FALLBACK
Route::fallback(fn() => response()->view('errors.404', [], 404));