<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Placeholder sementara untuk link navbar sebelum Tahap 4 & 5
    Route::get('/categories', fn() => redirect()->route('dashboard'))->name('categories.index');
    Route::get('/products', fn() => redirect()->route('dashboard'))->name('products.index');
    Route::get('/customers', fn() => redirect()->route('dashboard'))->name('customers.index');
    Route::get('/orders', fn() => redirect()->route('dashboard'))->name('orders.index');
});
