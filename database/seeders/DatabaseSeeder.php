<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@rekarya.test'],
            [
                'username' => 'admin_rekarya',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $buyer = User::firstOrCreate(
            ['email' => 'ahmad@rekarya.test'],
            [
                'username' => 'ahmad_eco',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $sellers = [
            'ecocraft' => User::firstOrCreate(
                ['email' => 'ecocraft@rekarya.test'],
                [
                    'username' => 'Toko_EcoCraft',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                ]
            ),
            'kreator' => User::firstOrCreate(
                ['email' => 'kreator@rekarya.test'],
                [
                    'username' => 'Kreator_Hijau',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                ]
            ),
            'perca' => User::firstOrCreate(
                ['email' => 'perca@rekarya.test'],
                [
                    'username' => 'Perca_Lestari',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                ]
            ),
            'plastika' => User::firstOrCreate(
                ['email' => 'plastika@rekarya.test'],
                [
                    'username' => 'Plastika_Baru',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                ]
            ),
        ];

        $productData = [
            ['seller' => 'ecocraft', 'name' => 'Kertas Daur Ulang A4 (20 lbr)', 'description' => 'Lembaran kertas daur ulang bertekstur alami dari limbah kertas kantor, cocok untuk undangan, jurnal, dan kerajinan tangan.', 'category' => 'bahan_olahan', 'waste_type' => 'Kertas & Karton', 'price' => 25000, 'stock' => 40, 'sold_count' => 142, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'kreator', 'name' => 'Tas Tote Kain Perca Denim', 'description' => 'Tas jinjing kuat hasil upcycling potongan kain denim sisa produksi konveksi dengan jahitan patchwork rapi.', 'category' => 'kreasi_jadi', 'waste_type' => 'Kain Perca', 'price' => 55000, 'stock' => 18, 'sold_count' => 58, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'perca', 'name' => 'Pot Tanaman Plastik Olahan', 'description' => 'Pot sukulen bermotif terrazzo hasil pres ulang tutup botol plastik HDPE.', 'category' => 'bahan_olahan', 'waste_type' => 'Plastik', 'price' => 18000, 'stock' => 55, 'sold_count' => 89, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'kreator', 'name' => 'Lampu Hias Botol Kaca', 'description' => 'Lampu meja estetik dari botol kaca bekas bersih lengkap dengan tutup gabus dan lampu kawat LED hangat.', 'category' => 'kreasi_jadi', 'waste_type' => 'Kaca & Logam', 'price' => 45000, 'stock' => 12, 'sold_count' => 42, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'perca', 'name' => 'Benang Katun Daur Ulang', 'description' => 'Gulungan benang katun warna-warni hasil pemintalan ulang sisa kain pabrik untuk rajutan dan makrame.', 'category' => 'bahan_olahan', 'waste_type' => 'Kain Perca', 'price' => 15000, 'stock' => 100, 'sold_count' => 120, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'ecocraft', 'name' => 'Nampan Kayu Palet Bekas', 'description' => 'Nampan saji kokoh dari kayu palet bekas yang diamplas halus dan dilapisi finishing ramah lingkungan.', 'category' => 'kreasi_jadi', 'waste_type' => 'Kayu & Organik', 'price' => 65000, 'stock' => 9, 'sold_count' => 25, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'plastika', 'name' => 'Lembaran Plastik HDPE Daur Ulang', 'description' => 'Bahan baku papan tipis plastik leleh ukuran 30×30 cm siap potong untuk kreasi furnitur mini atau aksesori.', 'category' => 'bahan_olahan', 'waste_type' => 'Plastik', 'price' => 32000, 'stock' => 35, 'sold_count' => 76, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'plastika', 'name' => 'Pouch Anyaman Kemasan Kopi', 'description' => 'Dompet serbaguna hasil anyaman rapi dari bungkus kopi sachet bekas yang sudah dicuci bersih.', 'category' => 'kreasi_jadi', 'waste_type' => 'Plastik', 'price' => 28000, 'stock' => 26, 'sold_count' => 64, 'status' => 'approved', 'rating' => 4],
            ['seller' => 'ecocraft', 'name' => 'Kompos Padat Organik (2 kg)', 'description' => 'Pupuk kompos matang siap pakai hasil fermentasi limbah daun kering dan sisa organik rumah tangga.', 'category' => 'bahan_olahan', 'waste_type' => 'Kayu & Organik', 'price' => 22000, 'stock' => 60, 'sold_count' => 95, 'status' => 'approved', 'rating' => 5],
            ['seller' => 'kreator', 'name' => 'Kardus Lipat Bekas (Menunggu Verifikasi)', 'description' => 'Contoh produk berstatus pending yang belum diverifikasi admin sehingga tidak boleh tampil di Home Page.', 'category' => 'bahan_olahan', 'waste_type' => 'Kertas & Karton', 'price' => 10000, 'stock' => 20, 'sold_count' => 0, 'status' => 'pending', 'rating' => null],
        ];

        $hasSampleOrder = DB::table('transactions')->where('invoice_code', 'INV-SEED-001')->exists();
        $transactionId = null;

        if (! $hasSampleOrder) {
            $transactionId = DB::table('transactions')->insertGetId([
                'invoice_code' => 'INV-SEED-001',
                'buyer_id' => $buyer->id,
                'subtotal' => 305000,
                'discount_amount' => 0,
                'packaging_option' => 'wadah_sendiri',
                'packaging_fee' => 0,
                'total_amount' => 305000,
                'payment_method' => 'qris',
                'status' => 'selesai',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($productData as $row) {
            $seller = $sellers[$row['seller']];

            $product = Product::firstOrCreate(
                ['user_id' => $seller->id, 'name' => $row['name']],
                [
                    'description' => $row['description'],
                    'category' => $row['category'],
                    'waste_type' => $row['waste_type'],
                    'price' => $row['price'],
                    'stock' => $row['stock'],
                    'sold_count' => $row['sold_count'],
                    'status' => $row['status'],
                ]
            );

            if ($transactionId && $row['rating'] !== null) {
                $itemId = DB::table('transaction_items')->insertGetId([
                    'transaction_id' => $transactionId,
                    'product_id' => $product->id,
                    'seller_id' => $seller->id,
                    'product_name_snapshot' => $product->name,
                    'price_snapshot' => $product->price,
                    'quantity' => 1,
                    'item_subtotal' => $product->price,
                    'item_discount' => 0,
                    'fulfillment_status' => 'selesai',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Review::create([
                    'transaction_item_id' => $itemId,
                    'product_id' => $product->id,
                    'user_id' => $buyer->id,
                    'rating' => $row['rating'],
                    'comment' => 'Barang sesuai deskripsi dan ramah lingkungan!',
                ]);
            }
        }
    }
}
