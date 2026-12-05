<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Autentikasi
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Terproteksi Login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kasir / POS (Dapat diakses Admin & Kasir)
    Route::get('/kasir', [PosController::class, 'index'])->name('pos.index');
    Route::post('/kasir/transaksi', [PosController::class, 'store'])->name('pos.store');
    Route::get('/kasir/struk/{transaction}', [PosController::class, 'receipt'])->name('pos.receipt');

    // Laporan Penjualan (Dapat diakses Admin & Kasir)
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Manajemen Master Data & Pengguna (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);
    });
});