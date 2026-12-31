<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin ReKarya',
            'username' => 'admin',
            'email' => 'admin@rekarya.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'eco_points' => 100,
            'language' => 'id',
        ]);

        $seller = User::create([
            'name' => 'Toko EcoCraft',
            'username' => 'ecocraft',
            'email' => 'eco@rekarya.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'eco_points' => 80,
            'language' => 'id',
        ]);

        $buyer = User::create([
            'name' => 'Budi Lestari',
            'username' => 'budi_eco',
            'email' => 'budi@rekarya.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'eco_points' => 50,
            'language' => 'id',
        ]);

        $p1 = Product::create([
            'user_id' => $seller->id,
            'name' => 'Kertas Daur Ulang A4 (20 lbr)',
            'description' => 'Lembaran kertas daur ulang bertekstur alami dari limbah kertas kantor. Cocok untuk undangan, jurnal, dan scrapbook.',
            'category' => 'bahan_olahan',
            'waste_type' => 'Kertas & Karton',
            'price' => 25000,
            'discount_percent' => 10,
            'discount_min_qty' => 5,
            'stock' => 40,
            'sold_count' => 142,
            'status' => 'approved',
        ]);

        Product::create([
            'user_id' => $seller->id,
            'name' => 'Tas Tote Kain Perca Denim',
            'description' => 'Tas tote kuat bermotif patchwork dari potongan denim sisa konveksi dengan jahitan ganda.',
            'category' => 'kreasi_jadi',
            'waste_type' => 'Kain Perca',
            'price' => 55000,
            'discount_percent' => 5,
            'discount_min_qty' => 3,
            'stock' => 18,
            'sold_count' => 38,
            'status' => 'approved',
        ]);

        Product::create([
            'user_id' => $seller->id,
            'name' => 'Pot Tanaman Plastik Olahan',
            'description' => 'Pot tanaman hias hasil cacahan dan press ulang plastik tutup botol warna-warni. Tahan air dan ringan.',
            'category' => 'bahan_olahan',
            'waste_type' => 'Plastik',
            'price' => 18000,
            'discount_percent' => 10,
            'discount_min_qty' => 5,
            'stock' => 32,
            'sold_count' => 54,
            'status' => 'approved',
        ]);

        Product::create([
            'user_id' => $seller->id,
            'name' => 'Lampu Hias Botol Kaca',
            'description' => 'Lampu dekoratif hangat dari botol kaca daur ulang lengkap dengan penutup gabus dan LED hemat energi.',
            'category' => 'kreasi_jadi',
            'waste_type' => 'Kaca & Logam',
            'price' => 45000,
            'discount_percent' => 5,
            'discount_min_qty' => 3,
            'stock' => 15,
            'sold_count' => 29,
            'status' => 'approved',
        ]);

        Product::create([
            'user_id' => $seller->id,
            'name' => 'Tatakan Gelas Kayu Palet',
            'description' => 'Tatakan gelas estetik dari potongan kayu palet bekas yang diamplas halus dan dilapisi beeswax.',
            'category' => 'kreasi_jadi',
            'waste_type' => 'Kayu & Organik',
            'price' => 22000,
            'discount_percent' => 5,
            'discount_min_qty' => 3,
            'stock' => 20,
            'status' => 'pending',
        ]);

        Review::create([
            'product_id' => $p1->id,
            'user_id' => $buyer->id,
            'rating' => 5,
            'rating_quality' => 5,
            'rating_packaging' => 5,
            'rating_shipping' => 5,
            'comment' => 'Tekstur kertasnya bagus, rapi, dan cocok sekali untuk undangan ramah lingkungan.',
            'tags' => ['Kualitas Bagus', 'Sesuai Deskripsi'],
            'eco_points' => 20,
        ]);

        Review::create([
            'product_id' => $p1->id,
            'user_id' => $admin->id,
            'rating' => 4,
            'rating_quality' => 4,
            'rating_packaging' => 5,
            'rating_shipping' => 4,
            'comment' => 'Warna krem alaminya estetik dan kemasan kardus daur ulangnya aman.',
            'tags' => ['Kemasan Rapi & Eco'],
            'is_anonymous' => true,
            'eco_points' => 20,
        ]);
    }
}
