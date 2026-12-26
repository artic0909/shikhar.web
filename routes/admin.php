<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::middleware('admin.auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tours', [DashboardController::class, 'tours'])->name('tours');
    Route::get('/themes', [DashboardController::class, 'themes'])->name('themes');
    Route::get('/enquiries', [DashboardController::class, 'enquiries'])->name('enquiries');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
