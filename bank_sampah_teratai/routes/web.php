<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\JenisSampahController;
use App\Http\Controllers\Pengelola\TransaksiController;
use App\Http\Controllers\Pengelola\LaporanController;
use App\Http\Controllers\Pengelola\PenarikanController;
use App\Http\Controllers\Anggota\RiwayatController;
use App\Http\Controllers\LandingPageController;

//Route::get('/', function () { return Redirect::route('login'); });

Route::get('/', [LandingPageController::class, 'index'])->name('landing');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::middleware('cekrole:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('jenis-sampah', JenisSampahController::class);
        Route::patch('users/{user}/verify', [UserController::class, 'verify'])->name('users.verify');
    });

    Route::middleware('cekrole:pengelola')->prefix('pengelola')->name('pengelola.')->group(function () {
        Route::resource('transaksi', TransaksiController::class);
        Route::resource('penarikan', PenarikanController::class)->only(['index', 'create', 'store']);
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/ekspor', [LaporanController::class, 'export'])->name('laporan.export');
    });

    Route::middleware('cekrole:anggota')->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    });

});