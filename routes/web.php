<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PublicAssetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Halaman publik yang terbuka saat QR code discan (tidak perlu login).
Route::get('/a/{token}', [PublicAssetController::class, 'show'])->name('public.asset.show');

// Import & Export Excel - taruh SEBELUM Route::resource() supaya
// /employees/export & /assets/export tidak "tertangkap" oleh rute show {employee}/{asset}.
Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
Route::post('/employees/import', [EmployeeController::class, 'import'])->name('employees.import');
Route::get('/assets/export', [AssetController::class, 'export'])->name('assets.export');
Route::post('/assets/import', [AssetController::class, 'import'])->name('assets.import');

// Cetak QR - taruh SEBELUM Route::resource('assets', ...) supaya
// /assets/print-qr (bulk) tidak "tertangkap" oleh rute show {asset}.
Route::get('/assets/print-qr', [AssetController::class, 'printQrBulk'])->name('assets.print-qr-bulk');
Route::get('/assets/{asset}/print-qr', [AssetController::class, 'printQr'])->name('assets.print-qr');

Route::resource('employees', EmployeeController::class);
Route::resource('assets', AssetController::class);
