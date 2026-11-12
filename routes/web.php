<?php

declare(strict_types=1);

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Front-Facing Portal & Back-Office Interface)
|--------------------------------------------------------------------------
*/

// Portal Publik
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/perkara/{perkara}', [PortalController::class, 'showPerkara'])->name('portal.perkara.show');
Route::get('/regulasi', [PortalController::class, 'regulasi'])->name('portal.regulasi');
Route::get('/inquiry/cetak-tanda-terima/{nomorTiket}', [PortalController::class, 'cetakTandaTerima'])->name('inquiry.tanda-terima');

// Back-Office Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.index');
Route::get('/klaim/{klaim}/sp2d', [DashboardController::class, 'cetakSp2d'])->name('klaim.sp2d');
