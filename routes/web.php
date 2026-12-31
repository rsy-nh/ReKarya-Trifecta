<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/barang/{id}', [ShopController::class, 'show'])->whereNumber('id')->name('products.show');
Route::get('/barang/{id}/ulasan', [ReviewController::class, 'index'])->whereNumber('id')->name('products.reviews');

// Tamu (Auth)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

// Pengguna Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Akun, Pengaturan, Bahasa, Notifikasi
    Route::get('/akun', [AuthController::class, 'account'])->defaults('tab', 'profil')->name('account.index');
    Route::put('/akun', [AuthController::class, 'updateProfile'])->name('account.update');
    Route::delete('/akun/foto', [AuthController::class, 'deletePicture'])->name('account.picture.delete');
    Route::put('/akun/password', [AuthController::class, 'updatePassword'])->name('account.password');
    Route::put('/akun/pengaturan', [AuthController::class, 'updateSettings'])->name('account.settings');
    Route::get('/bahasa', [AuthController::class, 'account'])->defaults('tab', 'bahasa')->name('language.index');
    Route::put('/bahasa', [AuthController::class, 'updateLanguage'])->name('language.update');
    Route::get('/notifikasi', [AuthController::class, 'account'])->defaults('tab', 'notifikasi')->name('notifications.index');
    Route::post('/notifikasi/baca', [AuthController::class, 'markNotificationsRead'])->name('notifications.read');

    // Keranjang, Checkout & Pesanan
    Route::get('/keranjang', [ShopController::class, 'cart'])->name('cart.index');
    Route::post('/keranjang/tambah/{product}', [ShopController::class, 'addToCart'])->name('cart.add');
    Route::patch('/keranjang/{cartId}', [ShopController::class, 'updateCart'])->whereNumber('cartId')->name('cart.update');
    Route::delete('/keranjang/{cartId}', [ShopController::class, 'removeCart'])->whereNumber('cartId')->name('cart.destroy');
    Route::post('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan', [ShopController::class, 'orders'])->name('orders.index');

    // Ulasan
    Route::get('/barang/{id}/ulasan/tulis', [ReviewController::class, 'create'])->whereNumber('id')->name('products.reviews.create');
    Route::post('/barang/{id}/ulasan', [ReviewController::class, 'store'])->whereNumber('id')->name('products.reviews.store');
    Route::post('/ulasan/{review}/membantu', [ReviewController::class, 'helpful'])->name('reviews.helpful');

    // Toko Saya (Penjual)
    Route::get('/toko', [ManageController::class, 'store'])->name('store.index');
    Route::post('/toko/produk', [ManageController::class, 'saveProduct'])->name('store.products.store');
    Route::put('/toko/produk/{product}', [ManageController::class, 'updateProduct'])->name('store.products.update');
    Route::delete('/toko/produk/{product}', [ManageController::class, 'deleteProduct'])->name('store.products.destroy');
    Route::patch('/toko/pesanan/{item}', [ManageController::class, 'updateOrderItemStatus'])->name('store.orders.status');

    // Panel Admin
    Route::get('/admin', [ManageController::class, 'admin'])->name('admin.dashboard');
    Route::patch('/admin/produk/{product}', [ManageController::class, 'verifyProduct'])->name('admin.products.verify');
    Route::delete('/admin/produk/{product}', [ManageController::class, 'adminDeleteProduct'])->name('admin.products.destroy');
    Route::patch('/admin/user/{user}/role', [ManageController::class, 'toggleRole'])->name('admin.users.role');
    Route::delete('/admin/user/{user}', [ManageController::class, 'deleteUser'])->name('admin.users.destroy');
});
