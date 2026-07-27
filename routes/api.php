<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// USER
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ADMIN
Route::post('/admin/login', [AdminAuthController::class, 'login']);
 Route::get('/barang/export/pdf', [BarangController::class, 'exportPdf']);
    Route::get('/barang/export/excel', [BarangController::class, 'exportExcel']);
     Route::get(
        '/transaksi/export/excel',
        [TransaksiController::class,'exportExcel']
    );
    Route::get(
    '/transaksi/export/pdf',
    [TransaksiController::class,'exportPdf']
);
Route::get(
    '/detail-transaksi/{id}/export-excel',
    [DetailTransaksiController::class, 'exportExcel']
);

Route::get(
    '/detail-transaksi/{id}/export-pdf',
    [DetailTransaksiController::class,'exportPdf']
);
Route::get(
    '/transaksi/{id}/struk',
    [TransaksiController::class, 'printStruk']
);
Route::apiResource('barang', BarangController::class)
    ->only(['index', 'show']);

Route::apiResource('bahan-baku', BahanBakuController::class)
    ->only(['index', 'show']);

Route::apiResource('transaksi', TransaksiController::class)
    ->only(['index', 'show']);


Route::get('/dashboard', [DashboardController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {

    // USER
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
     Route::get('/riwayat-transaksi', [TransaksiController::class,'riwayat']);

    // ADMIN
    Route::get('/admin/me', [AdminAuthController::class, 'me']);
    Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

    // ADMIN MENU

    Route::apiResource('barang', BarangController::class)
        ->except(['index', 'show']);

    Route::apiResource('bahan-baku', BahanBakuController::class)
        ->except(['index', 'show']);

    Route::apiResource('transaksi', TransaksiController::class)
        ->except(['index', 'show']);
});
