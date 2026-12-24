<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Placeholder sementara agar link di Home Page tidak error sebelum tahap Login & Detail Barang
Route::get('/login', fn() => 'Halaman Login ReKarya (akan dibuat di tahap berikutnya)')->name('login');
Route::get('/barang/{product}', fn($product) => "Halaman Detail Barang ID: {$product} (akan dibuat di tahap berikutnya)")->name('products.show');
