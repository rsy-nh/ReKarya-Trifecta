<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Home & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/barang/{id}', fn ($id) => "Halaman Detail Barang ID: {$id} (tahap berikutnya)")->name('products.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Placeholder sementara untuk menu Header & Dropdown Profil
    Route::get('/keranjang', fn () => 'Halaman Keranjang (tahap berikutnya)')->name('cart.index');
    Route::post('/keranjang/tambah/{product}', fn ($product) => back()->with('status', 'Fitur tambah ke keranjang akan segera aktif.'))->name('cart.add');
    Route::get('/notifikasi', fn () => 'Halaman Notifikasi (tahap berikutnya)')->name('notifications.index');
    Route::get('/akun', fn () => 'Halaman Akun Saya (tahap berikutnya)')->name('account.index');
    Route::get('/pengaturan', fn () => 'Halaman Pengaturan (tahap berikutnya)')->name('settings.index');
    Route::get('/toko-saya', fn () => 'Halaman Toko Saya / Jual (tahap berikutnya)')->name('seller.products');
    Route::get('/pesanan-saya', fn () => 'Halaman Pesanan Saya (tahap berikutnya)')->name('orders.index');
    Route::get('/admin', fn () => 'Halaman Panel Admin (tahap berikutnya)')->name('admin.dashboard');
});