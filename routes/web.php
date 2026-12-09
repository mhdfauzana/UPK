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

// Back-Office Dashboard
Route::get('/admin/masuk', [DashboardController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/masuk', [DashboardController::class, 'loginAdmin'])->middleware('throttle:6,1')->name('admin.login.store');
Route::post('/admin/keluar', [DashboardController::class, 'logoutAdmin'])->name('admin.logout');
Route::patch('/admin/perkara/{perkara}/status', [DashboardController::class, 'updatePerkaraStatus'])->name('admin.perkara.status');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.index');
