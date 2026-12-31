<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Home & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/barang/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/barang/{id}/ulasan', [ProductReviewController::class, 'index'])->name('products.reviews');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Tulis & Kirim Ulasan Produk
    Route::get('/barang/{id}/ulasan/tulis', [ProductReviewController::class, 'create'])->name('products.reviews.create');
    Route::post('/barang/{id}/ulasan', [ProductReviewController::class, 'store'])->name('products.reviews.store');

    // Menu Dropdown Profil (Settings)
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');

    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/toko-saya', [StoreController::class, 'index'])->name('seller.products');

    Route::get('/bahasa', [LanguageController::class, 'index'])->name('language.index');
    Route::put('/bahasa', [LanguageController::class, 'update'])->name('language.update');

    Route::get('/eco-point', fn () => 'Halaman Eco Point (tahap berikutnya)')->name('eco-point.index');
    Route::get('/customer-support', fn () => 'Halaman Customer Support (tahap berikutnya)')->name('support.index');

    // Placeholder sementara untuk menu Header
    Route::get('/keranjang', fn () => 'Halaman Keranjang (tahap berikutnya)')->name('cart.index');
    Route::post('/keranjang/tambah/{product}', fn ($product) => back()->with('status', 'Fitur tambah ke keranjang akan segera aktif.'))->name('cart.add');
    Route::get('/notifikasi', fn () => 'Halaman Notifikasi (tahap berikutnya)')->name('notifications.index');
    Route::get('/admin', fn () => 'Halaman Panel Admin (tahap berikutnya)')->name('admin.dashboard');
});