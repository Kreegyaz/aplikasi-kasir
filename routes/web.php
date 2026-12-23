<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('penjualan', PenjualanController::class)->only('index', 'create', 'store', 'show');

    Route::middleware('can:admin')->group(function () {
        Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
        Route::delete('/pembelian/{id}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');
        Route::resource('pembelian', PembelianController::class)->only('index', 'create', 'store', 'show');
        Route::resources([
            'kategori' => KategoriController::class,
            'produk' => ProdukController::class,
            'member' => MemberController::class,
            'supplier' => SupplierController::class,
            'pengeluaran' => PengeluaranController::class,
            'user' => UserController::class,
        ], ['except' => ['create', 'show', 'edit']]);
        Route::get('/laporan', LaporanController::class)->name('laporan');
        Route::get('/riwayat', RiwayatController::class)->name('riwayat');
        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('setting.edit');
        Route::patch('/pengaturan', [SettingController::class, 'update'])->name('setting.update');
    });
});
