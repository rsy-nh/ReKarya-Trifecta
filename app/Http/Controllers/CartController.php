<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Product $product): RedirectResponse
    {
        if ($product->status !== 'approved') {
            return back()->with('cart_error', 'Produk belum tersedia untuk dibeli.');
        }

        if ($product->user_id === Auth::id()) {
            return back()->with('cart_error', 'Kamu tidak dapat menambahkan produk sendiri ke keranjang.');
        }

        if ($product->stock < 1) {
            return back()->with('cart_error', "Stok \"{$product->name}\" sedang habis.");
        }

        $userId = Auth::id();

        $existing = DB::table('carts')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            if ($existing->quantity >= $product->stock) {
                return back()->with('cart_error', "Jumlah \"{$product->name}\" di keranjang sudah mencapai stok maksimal.");
            }

            DB::table('carts')
                ->where('id', $existing->id)
                ->update([
                    'quantity' => $existing->quantity + 1,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('carts')->insert([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('cart_success', "\"{$product->name}\" berhasil ditambahkan ke keranjang.");
    }
}

