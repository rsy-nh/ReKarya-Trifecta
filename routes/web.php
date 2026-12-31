<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\SettingController;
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

    // Pengaturan Akun
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::put('/', [SettingController::class, 'update'])->name('update');
        Route::get('/unduh-data', [SettingController::class, 'downloadData'])->name('download');
        Route::delete('/perangkat/{sessionId}', [SettingController::class, 'logoutDevice'])->name('device.logout');
        Route::delete('/hapus-akun', [SettingController::class, 'destroyAccount'])->name('account.destroy');
    });

    // Alias agar menu header/dropdown yang masih memanggil route('settings.index') tidak error
    Route::get('/settings', fn () => redirect()->route('pengaturan.index'))->name('settings.index');

    // Placeholder sementara untuk menu Header & Dropdown Profil
    Route::get('/keranjang', fn () => 'Halaman Keranjang (tahap berikutnya)')->name('cart.index');
    Route::post('/keranjang/tambah/{product}', fn ($product) => back()->with('status', 'Fitur tambah ke keranjang akan segera aktif.'))->name('cart.add');
    Route::get('/notifikasi', fn () => 'Halaman Notifikasi (tahap berikutnya)')->name('notifications.index');
    Route::get('/akun', fn () => 'Halaman Akun Saya (tahap berikutnya)')->name('account.index');
    Route::get('/toko-saya', fn () => 'Halaman Toko Saya / Jual (tahap berikutnya)')->name('seller.products');
    Route::get('/pesanan-saya', fn () => 'Halaman Pesanan Saya (tahap berikutnya)')->name('orders.index');
    Route::get('/admin', fn () => 'Halaman Panel Admin (tahap berikutnya)')->name('admin.dashboard');
});
