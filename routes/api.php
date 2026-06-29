<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\ProfileController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
Route::get('/user', [AuthController::class,'user']);
Route::post('/logout', [AuthController::class,'logout']);
// API Kategori
    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori', [KategoriController::class, 'store']);
    Route::put('/kategori/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);
// Transaksi
    Route::get('/transaksi', [TransaksiController::class,'index']);
    Route::post('/transaksi', [TransaksiController::class,'store']);
    Route::put('/transaksi/{id}', [TransaksiController::class,'update']);
    Route::delete('/transaksi/{id}', [TransaksiController::class,'destroy']);
//budget
    Route::get('/budget', [BudgetController::class, 'index']);
    Route::post('/budget', [BudgetController::class, 'store']);
    Route::put('/budget/{id}', [BudgetController::class, 'update']);
    Route::delete('/budget/{id}', [BudgetController::class, 'destroy']);
//dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/chart', [DashboardController::class, 'chart']);
//laporan
    Route::get('/laporan', [LaporanController::class, 'index']);
    // Profile
Route::get('/profile', [ProfileController::class, 'index']);
Route::put('/profile', [ProfileController::class, 'update']);
Route::put('/profile/password', [ProfileController::class, 'changePassword']);
Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto']);
});
