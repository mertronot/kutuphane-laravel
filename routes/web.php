<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KitapController;
use App\Http\Controllers\OduncController;
use App\Http\Controllers\UyeController;
use Illuminate\Support\Facades\Route;

// Giriş ve Çıkış Rotaları (Herkesin erişimine açık)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kütüphane Yönetim Paneli (Yalnızca doğrulanmış yöneticilere açık)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kitaps', KitapController::class);
    Route::resource('oduncs', OduncController::class);
    Route::patch('oduncs/{odunc}/iade', [OduncController::class, 'iadeEt'])->name('oduncs.iade');

    Route::resource('uyes', UyeController::class);
    Route::resource('kategoris', KategoriController::class);
});
