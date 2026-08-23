<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/assets');

Route::resource('employees', EmployeeController::class);
Route::resource('assets', AssetController::class);

// Catatan: rute publik untuk scan QR (/a/{token}) akan ditambahkan
// pada tahap fitur "generate & cetak QR code".
