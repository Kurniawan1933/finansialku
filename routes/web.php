<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;

// ==============================
// HALAMAN AWAL
// ==============================
Route::get('/', function () {
    return redirect('/login');
});

// ==============================
// AUTHENTICATION - LOGIN
// ==============================
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==============================
// AUTHENTICATION - REGISTER
// ==============================
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'simpan'])->name('register.simpan');

// ==============================
// PROTECTED ROUTES (Requires Authentication)
// ==============================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kategori
    Route::prefix('kategori')->name('kategori.')->group(function () {
        Route::get('/', [KategoriController::class, 'index'])->name('index');
        Route::get('/tambah', [KategoriController::class, 'tambah'])->name('tambah');
        Route::post('/simpan', [KategoriController::class, 'simpan'])->name('simpan');
        Route::get('/edit/{id}', [KategoriController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [KategoriController::class, 'update'])->name('update');
        Route::post('/hapus/{id}', [KategoriController::class, 'hapus'])->name('hapus');
    });

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/tambah', [TransaksiController::class, 'tambah'])->name('tambah');
        Route::post('/simpan', [TransaksiController::class, 'simpan'])->name('simpan');
        Route::get('/edit/{id}', [TransaksiController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [TransaksiController::class, 'update'])->name('update');
        Route::post('/hapus/{id}', [TransaksiController::class, 'hapus'])->name('hapus');
    });

    // Budget
    Route::prefix('budget')->name('budget.')->group(function () {
        Route::get('/', [BudgetController::class, 'index'])->name('index');
        Route::get('/tambah', [BudgetController::class, 'tambah'])->name('tambah');
        Route::post('/simpan', [BudgetController::class, 'simpan'])->name('simpan');
        Route::get('/edit/{id}', [BudgetController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [BudgetController::class, 'update'])->name('update');
        Route::post('/hapus/{id}', [BudgetController::class, 'hapus'])->name('hapus');
    });

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/pdf', [ExportController::class, 'pdf'])->name('pdf');
        Route::get('/excel', [ExportController::class, 'excel'])->name('excel');
    });

    // ===========================
// Profile
// ===========================
Route::put('/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');

Route::put('/password/update', [ProfileController::class, 'changePassword'])
    ->name('password.update');

Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])
    ->name('profile.photo');

});
