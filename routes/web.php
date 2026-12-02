<?php

use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\KamarController;
use App\Http\Controllers\Owner\KosController;
use App\Http\Controllers\Owner\PenghuniController;
use App\Http\Controllers\Owner\TransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('katalog.index');
Route::get('/kos/{kos}', [CatalogController::class, 'show'])->name('katalog.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    Route::middleware('role:pemilik')->prefix('pemilik')->name('pemilik.')->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::resource('kos', KosController::class)->except(['show'])->parameters(['kos' => 'kos']);
        Route::resource('kos.kamar', KamarController::class)->except(['show'])->parameters(['kos' => 'kos', 'kamar' => 'kamar']);
        Route::patch('kos/{kos}/kamar/{kamar}/status', [KamarController::class, 'status'])
            ->name('kos.kamar.status');

        Route::resource('penghuni', PenghuniController::class)->except(['show']);
        Route::resource('transaksi', TransaksiController::class)->except(['show']);
        Route::patch('transaksi/{transaksi}/lunas', [TransaksiController::class, 'lunas'])
            ->name('transaksi.lunas');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verifikasi.index');
        Route::patch('/verifikasi/{kos}', [VerificationController::class, 'approve'])->name('verifikasi.approve');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
