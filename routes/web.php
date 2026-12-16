<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BerandaController;

// ============================================
// PUBLIC ROUTES (Halaman Depan)
// ============================================
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/artikel', [BerandaController::class, 'articleIndex'])->name('articles.index');
Route::get('/artikel/{slug}', [BerandaController::class, 'articleShow'])->name('article.show');

// ============================================
// AUTH ROUTES (Login / Logout)
// ============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================
// ADMIN ROUTES (Dashboard, User, Artikel, Mahasiswa)
// ============================================
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::resource('mahasiswa', MahasiswaController::class);
});
