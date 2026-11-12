<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AgingAnalysisController;
use App\Http\Controllers\Api\BukuKasController;
use App\Http\Controllers\Api\DanaTitipanController;
use App\Http\Controllers\Api\KlaimApprovalController;
use App\Http\Controllers\Api\PerkaraController;
use App\Http\Controllers\Public\PublicInquiryController;
use App\Http\Controllers\Public\PublicKlaimController;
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

    // Portal Layanan Mandiri UPK (Inquiry & Tracking)
    Route::post('/inquiry/search-hak', [PublicInquiryController::class, 'searchHakUpk']);
    Route::get('/inquiry/track-klaim/{nomorTiket}', [PublicInquiryController::class, 'trackKlaim']);

    // Pengajuan Klaim Online
    Route::post('/klaim', [PublicKlaimController::class, 'store']);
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
    Route::post('/tagihan/{tagihan}/dividen', [PerkaraController::class, 'tetapkanDividen']);

    // Pencatatan Dana Titipan UPK (Transparansi & Daluwarsa)
    Route::get('/dana-titipan', [DanaTitipanController::class, 'index']);
    Route::post('/dana-titipan', [DanaTitipanController::class, 'store']);

    // Penatausahaan Buku Kas UPK
    Route::get('/buku-kas', [BukuKasController::class, 'index']);
    Route::get('/buku-kas/{subKas}', [BukuKasController::class, 'show']);
    Route::post('/buku-kas/mutasi', [BukuKasController::class, 'catatMutasi']);

    // Alur Persetujuan Klaim (4-Tier Multi-Approval Workflow)
    Route::get('/klaim', [KlaimApprovalController::class, 'index']);
    Route::get('/klaim/{klaim}', [KlaimApprovalController::class, 'show']);
    Route::post('/klaim/{klaim}/verifikasi-berkas', [KlaimApprovalController::class, 'verifikasiBerkas']); // Tier 1
    Route::post('/klaim/{klaim}/validasi-kurator', [KlaimApprovalController::class, 'validasiKurator']);   // Tier 2
    Route::post('/klaim/{klaim}/setujui-pimpinan', [KlaimApprovalController::class, 'setujuiPimpinan']);   // Tier 3
    Route::post('/klaim/{klaim}/cairkan-dana', [KlaimApprovalController::class, 'cairkanDana']);         // Tier 4

    // Modul Aging Analysis
    Route::get('/aging-analysis', [AgingAnalysisController::class, 'index']);
    Route::get('/aging-analysis/expiring', [AgingAnalysisController::class, 'expiring']);
});
