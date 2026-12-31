<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FuelLogController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [FuelLogController::class, 'index'])->name('home');

    Route::resource('fuel-logs', FuelLogController::class);
    Route::delete('/fuel-logs-purge', [FuelLogController::class, 'purgeObsolete'])->name('fuel-logs.purge');

    Route::resource('vehicles', VehicleController::class);

    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::put('/admin/settings/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/admin/settings/password', [AdminController::class, 'updatePassword'])->name('admin.password.update');
});
