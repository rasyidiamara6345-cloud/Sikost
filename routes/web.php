<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// CRUD Data Kamar
Route::resource('rooms', RoomController::class);

// CRUD Data Penyewa
Route::resource('tenants', TenantController::class);

// CRUD Data Pembayaran
Route::resource('payments', PaymentController::class);

// Laporan
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
