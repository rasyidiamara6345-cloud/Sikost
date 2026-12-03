<?php

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;

// Route Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('rooms', RoomController::class);

    Route::resource('tenants', TenantController::class);

    Route::resource('payments', PaymentController::class);

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

        Route::get('/reports/pdf', [ReportController::class, 'pdf'])
    ->name('reports.pdf');

    Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings.index');

    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])
    ->name('settings.profile.update');

    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])
    ->name('settings.password.update');
});