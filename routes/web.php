<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Privat (Authenticated)
|--------------------------------------------------------------------------
| Seluruh fitur internal toko dilindungi middleware 'auth' agar pengguna
| wajib melakukan autentikasi terlebih dahulu sebelum mengaksesnya.
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
/*
|--------------------------------------------------------------------------
| Rute Publik (Guest)
|--------------------------------------------------------------------------
| Hanya dapat diakses oleh pengguna yang belum login. Jika sudah login,
| Laravel otomatis mengarahkan pengguna ke halaman dashboard.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});



    // Registrasi rute CRUD standar (index, create, store, edit, update, destroy) tanpa halaman detail (show)
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);

    // Rute sementara untuk menu navbar sebelum modul Pelanggan & Pesanan (Tahap 5) dikerjakan
    Route::get('/customers', fn() => redirect()->route('dashboard'))->name('customers.index');
    Route::get('/orders', fn() => redirect()->route('dashboard'))->name('orders.index');
