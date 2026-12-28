<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            // Preferensi Umum
            $table->string('bahasa')->default('id');
            $table->string('zona_waktu')->default('Asia/Jakarta');
            $table->string('mata_uang')->default('IDR');
            $table->string('opsi_kemasan')->default('wadah_sendiri');

            // Notifikasi & Komunikasi
            $table->boolean('notif_status_pesanan')->default(true);
            $table->boolean('notif_promo_eco')->default(true);
            $table->boolean('notif_pesan')->default(true);
            $table->boolean('notif_newsletter')->default(false);

            // Privasi & Keamanan
            $table->boolean('tampilkan_toko')->default(true);
            $table->boolean('two_factor_enabled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};