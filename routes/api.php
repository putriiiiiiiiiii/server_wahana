<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WahanaController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\TransaksiController;

// Auth Routes (Public)
Route::post('/login', [AuthController::class, 'login']);

// Auth Routes (Protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Wahana API Routes
Route::apiResource('wahana', WahanaController::class);

// Pengunjung API Routes
Route::apiResource('pengunjung', PengunjungController::class)->only(['store', 'show']);

// Tiket API Routes
Route::apiResource('tiket', TiketController::class)->only(['store', 'index', 'show']);

// Transaksi API Routes
Route::apiResource('transaksi', TransaksiController::class)->only(['store', 'show']);
Route::get('transaksi/riwayat/{pengunjung_id}', [TransaksiController::class, 'history'])->name('transaksi.history');

// Staff Protected Routes
Route::middleware(['auth:sanctum', 'is.staff'])->group(function () {
    // Wahana CRUD untuk staff
    Route::put('/staff/wahana/{id}', [WahanaController::class, 'update']);
    Route::delete('/staff/wahana/{id}', [WahanaController::class, 'destroy']);
    Route::post('/staff/wahana', [WahanaController::class, 'store']);
    
    // Tiket CRUD untuk staff
    Route::put('/staff/tiket/{id}', [TiketController::class, 'update']);
    Route::delete('/staff/tiket/{id}', [TiketController::class, 'destroy']);
    Route::post('/staff/tiket', [TiketController::class, 'store']);
    
    // Transaksi CRUD untuk staff
    Route::put('/staff/transaksi/{id}', [TransaksiController::class, 'update']);
    Route::delete('/staff/transaksi/{id}', [TransaksiController::class, 'destroy']);
    Route::post('/staff/transaksi', [TransaksiController::class, 'store']);
});
