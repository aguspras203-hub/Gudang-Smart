<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman Publik (Landing Page & Sub-Halaman) ----------
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/modul', function () {
    return view('modul');
})->name('modul');

Route::get('/keunggulan', function () {
    return view('keunggulan');
})->name('keunggulan');

Route::redirect('/dashboard', '/admin/dashboard');

// ---------- Autentikasi ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Area admin (wajib login) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ===== Hanya Manager Gudang =====
    Route::middleware('role:manager')->group(function () {
        Route::get('barang/trash', [BarangController::class, 'trash'])->name('barang.trash');
        Route::patch('barang/{id}/restore', [BarangController::class, 'restore'])->name('barang.restore');
        Route::delete('barang/{id}/force-delete', [BarangController::class, 'forceDelete'])->name('barang.force-delete');

        Route::resource('barang', BarangController::class)->except(['index', 'show']);

        Route::resource('suppliers', SupplierController::class);
        Route::get('kategori', [KategoriBarangController::class, 'index'])->name('kategori.index');
        Route::post('kategori', [KategoriBarangController::class, 'store'])->name('kategori.store');
        Route::delete('kategori/{kategori}', [KategoriBarangController::class, 'destroy'])->name('kategori.destroy');
        Route::get('laporan-mutasi', [MutasiStokController::class, 'laporan'])->name('mutasi.laporan');
    });

    // ===== Manager & Staff =====
    Route::resource('barang', BarangController::class)->only(['index', 'show']);

    Route::get('mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::get('mutasi/export', [MutasiStokController::class, 'export'])->name('mutasi.export');
    Route::get('mutasi/create', [MutasiStokController::class, 'create'])->name('mutasi.create');
    Route::post('mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');
    Route::get('mutasi/{mutasi}/cetak', [MutasiStokController::class, 'cetak'])->name('mutasi.cetak');
});