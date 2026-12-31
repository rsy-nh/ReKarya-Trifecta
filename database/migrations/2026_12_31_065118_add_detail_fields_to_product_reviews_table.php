<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_reviews')) {
            return;
        }

        Schema::table('product_reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('product_reviews', 'rating_quality')) {
                $table->unsignedTinyInteger('rating_quality')->nullable()->after('rating');
            }
            if (!Schema::hasColumn('product_reviews', 'rating_packaging')) {
                $table->unsignedTinyInteger('rating_packaging')->nullable()->after('rating_quality');
            }
            if (!Schema::hasColumn('product_reviews', 'rating_shipping')) {
                $table->unsignedTinyInteger('rating_shipping')->nullable()->after('rating_packaging');
            }
            if (!Schema::hasColumn('product_reviews', 'photos')) {
                $table->json('photos')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('product_reviews', 'video')) {
                $table->string('video')->nullable()->after('photos');
            }
            if (!Schema::hasColumn('product_reviews', 'eco_points')) {
                $table->unsignedInteger('eco_points')->default(0)->after('helpful_count');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('product_reviews')) {
            return;
        }

        Schema::table('product_reviews', function (Blueprint $table) {
            $columns = array_filter([
                'rating_quality',
                'rating_packaging',
                'rating_shipping',
                'photos',
                'video',
                'eco_points',
            ], fn ($col) => Schema::hasColumn('product_reviews', $col));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
