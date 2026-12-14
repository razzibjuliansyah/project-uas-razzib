<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi', [HomeController::class, 'koleksi'])->name('koleksi');
Route::get('/koleksi/{produk}', [HomeController::class, 'show'])->name('katalog.show');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Backend (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('produk/export-pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
});
