<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master: users (akun, peran, poin eco, bahasa, pengaturan JSON)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->string('profile_picture')->nullable();
            $table->unsignedInteger('eco_points')->default(0);
            $table->enum('language', ['id', 'en'])->default('id');
            $table->json('settings')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Master: products (produk, gambar, galeri JSON, diskon, status moderasi)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->text('description');
            $table->enum('category', ['bahan_olahan', 'kreasi_jadi']);
            $table->string('waste_type', 50);
            $table->decimal('price', 12, 2);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->unsignedInteger('discount_min_qty')->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sold_count')->default(0);
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'deleted'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'category']);
        });

        // 3. carts (keranjang belanja)
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('packaging_option', ['wadah_sendiri', 'kardus_daur_ulang'])->default('wadah_sendiri');
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });

        // 4. Transaksi: transactions (header pesanan)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code', 30)->unique();
            $table->foreignId('buyer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->enum('packaging_option', ['wadah_sendiri', 'kardus_daur_ulang'])->default('wadah_sendiri');
            $table->decimal('packaging_fee', 12, 2)->default(0);
            $table->unsignedInteger('eco_points_used')->default(0);
            $table->unsignedInteger('eco_points_earned')->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_method', ['tunai', 'qris', 'transfer'])->default('qris');
            $table->enum('status', ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_pembayaran');
            $table->timestamps();
        });

        // 5. Transaksi: transaction_items (detail item per penjual)
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('product_name_snapshot', 150);
            $table->decimal('price_snapshot', 12, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('item_subtotal', 12, 2);
            $table->decimal('item_discount', 12, 2)->default(0);
            $table->enum('fulfillment_status', ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });

        // 6. reviews (ulasan 3 aspek, foto JSON, video, tag, eco_points)
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('transaction_item_id')->nullable()->unique()->constrained('transaction_items')->nullOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->unsignedTinyInteger('rating_quality')->nullable();
            $table->unsignedTinyInteger('rating_packaging')->nullable();
            $table->unsignedTinyInteger('rating_shipping')->nullable();
            $table->text('comment');
            $table->json('tags')->nullable();
            $table->json('photos')->nullable();
            $table->string('video')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->unsignedInteger('helpful_count')->default(0);
            $table->unsignedInteger('eco_points')->default(0);
            $table->timestamps();
        });

        // 7. notifications (notifikasi pesanan & alasan moderasi admin)
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('message');
            $table->string('type', 40)->default('info');
            $table->text('reason')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
        Schema::dropIfExists('users');
    }
};
