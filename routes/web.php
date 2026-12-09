<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Halaman awal diarahkan ke dashboard
Route::redirect('/', '/admin/dashboard');
Route::redirect('/dashboard', '/admin/dashboard');

// ---------- Autentikasi ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Area admin (wajib login) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Rute konvensional: semua peran yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ===== Hanya Manager Gudang =====
    Route::middleware('role:manager')->group(function () {

        // Route soft delete (harus sebelum resource)
        Route::get('barang/trash', [BarangController::class, 'trash'])->name('barang.trash');
        Route::patch('barang/{id}/restore', [BarangController::class, 'restore'])->name('barang.restore');
        Route::delete('barang/{id}/force-delete', [BarangController::class, 'forceDelete'])->name('barang.force-delete');

        // Tambah / ubah / hapus barang
        Route::resource('barang', BarangController::class)->except(['index', 'show']);

        // Data master supplier & kategori
        Route::resource('suppliers', SupplierController::class);
        Route::get('kategori', [KategoriBarangController::class, 'index'])->name('kategori.index');
        Route::post('kategori', [KategoriBarangController::class, 'store'])->name('kategori.store');
        Route::delete('kategori/{kategori}', [KategoriBarangController::class, 'destroy'])->name('kategori.destroy');
    });

    // ===== Manager & Staff =====
    // Melihat katalog barang
    Route::resource('barang', BarangController::class)->only(['index', 'show']);

    // Transaksi barang masuk / keluar, cetak bukti & export CSV
    Route::get('mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::get('mutasi/export', [MutasiStokController::class, 'export'])->name('mutasi.export');
    Route::get('mutasi/create', [MutasiStokController::class, 'create'])->name('mutasi.create');
    Route::post('mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');
    Route::get('mutasi/{mutasi}/cetak', [MutasiStokController::class, 'cetak'])->name('mutasi.cetak');
});