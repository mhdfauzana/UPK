<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AgingAnalysisController;
use App\Http\Controllers\Api\BukuKasController;
use App\Http\Controllers\Api\DanaTitipanController;
use App\Http\Controllers\Api\PerkaraController;
use App\Http\Controllers\Public\PublicPerkaraController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Front-Facing Portal)
|--------------------------------------------------------------------------
*/
Route::prefix('public')->group(function (): void {
    // Pusat Informasi Perkara Kepailitan
    Route::get('/perkara', [PublicPerkaraController::class, 'index']);
    Route::get('/perkara/{perkara}', [PublicPerkaraController::class, 'show']);

    // Transparansi Dana Titipan UPK Terbuka
    Route::get('/dana-titipan', [DanaTitipanController::class, 'publicList']);

});

/*
|--------------------------------------------------------------------------
| Internal Back-Office Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function (): void {
    // Manajemen Perkara & Verifikasi Piutang
    Route::apiResource('perkara', PerkaraController::class);
    Route::post('/perkara/{perkara}/tagihan', [PerkaraController::class, 'storeTagihan']);
    Route::post('/perkara/{perkara}/aset-lelang', [PerkaraController::class, 'storeAsetLelang']);
    Route::post('/tagihan/{tagihan}/dividen', [PerkaraController::class, 'tetapkanDividen']);

    // Pencatatan Dana Titipan UPK (Transparansi & Daluwarsa)
    Route::get('/dana-titipan', [DanaTitipanController::class, 'index']);
    Route::post('/dana-titipan', [DanaTitipanController::class, 'store']);

    // Penatausahaan Buku Kas UPK
    Route::get('/buku-kas', [BukuKasController::class, 'index']);
    Route::get('/buku-kas/{subKas}', [BukuKasController::class, 'show']);
    Route::post('/buku-kas/mutasi', [BukuKasController::class, 'catatMutasi']);

    // Modul Aging Analysis
    Route::get('/aging-analysis', [AgingAnalysisController::class, 'index']);
    Route::get('/aging-analysis/expiring', [AgingAnalysisController::class, 'expiring']);
});
