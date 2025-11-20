<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// === AUTH ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// === DASHBOARD PER ROLE ===
Route::middleware('auth')->group(function () {

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    });

    Route::prefix('pembimbing')->middleware('role:pembimbing')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('pembimbing.dashboard');
    });

    Route::prefix('siswa')->middleware('role:siswa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('siswa.dashboard');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
