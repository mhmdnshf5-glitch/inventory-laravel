<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pergerakan-stok', [MovementController::class, 'index'])->name('movements.index');
    Route::get('/pergerakan-stok/create', [MovementController::class, 'create'])->name('movements.create');
    Route::post('/pergerakan-stok', [MovementController::class, 'store'])->name('movements.store');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    Route::resource('products', ProductController::class);
});