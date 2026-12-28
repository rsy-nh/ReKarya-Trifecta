<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductController extends Controller
{
  
    private function sampleCatalog(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Kertas Daur Ulang A4 (20 lbr)',
                'category' => 'Bahan Olahan',
                'waste_type' => 'Kertas & Karton',
                'price' => 25000,
                'discount_percent' => 10,
                'discount_min_qty' => 5,
                'stock' => 40,
                'sold' => 142,
                'rating' => 5.0,
                'review_count' => 12,
                'seller_name' => 'Toko_EcoCraft',
                'seller_subtitle' => 'Penjual Produk Daur Ulang Terverifikasi',
                'description' => 'Lembaran kertas daur ulang bertekstur alami dari limbah kertas kantor yang sudah disortir dan diolah ulang. Cocok untuk undangan, jurnal, scrapbook, maupun proyek kerajinan tangan ramah lingkungan.',
                'art' => 'paper',
                'gallery' => [],
                'reviews' => [
                    [
                        'user' => 'ahmad_eco',
                        'rating' => 5,
                        'comment' => 'Tekstur kertasnya bagus, rapi, dan cocok sekali untuk undangan cetak.',
                    ],
                    [
                        'user' => 'siti_kreasi',
                        'rating' => 5,
                        'comment' => 'Pengemasan aman dan sesuai deskripsi. Pasti pesan lagi untuk tugas berikutnya.',
                    ],
                ],
            ],
            2 => [
                'id' => 2,
                'name' => 'Tas Tote Kain Perca Denim',
                'category' => 'Kreasi Jadi',
                'waste_type' => 'Tekstil & Kain Perca',
                'price' => 55000,
                'discount_percent' => 10,
                'discount_min_qty' => 3,
                'stock' => 18,
                'sold' => 38,
                'rating' => 5.0,
                'review_count' => 9,
                'seller_name' => 'Kreator_Hijau',
                'seller_subtitle' => 'Penjual Produk Daur Ulang Terverifikasi',
                'description' => 'Tas tote kuat dengan motif patchwork dari potongan kain denim sisa produksi konveksi. Dilengkapi jahitan ganda dan ruang luas untuk buku kuliah atau belanja harian.',
                'art' => 'tote',
                'gallery' => [],
                'reviews' => [
                    [
                        'user' => 'budi_lestari',
                        'rating' => 5,
                        'comment' => 'Bahannya tebal dan motif perca denimnya unik, muat laptop 14 inci.',
                    ],
                ],
            ],
            3 => [
                'id' => 3,
                'name' => 'Pot Tanaman Plastik Olahan',
                'category' => 'Bahan Olahan',
                'waste_type' => 'Plastik PP & HDPE',
                'price' => 18000,
                'discount_percent' => 10,
                'discount_min_qty' => 5,
                'stock' => 32,
                'sold' => 54,
                'rating' => 5.0,
                'review_count' => 11,
                'seller_name' => 'Perca_Lestari',
                'seller_subtitle' => 'Penjual Produk Daur Ulang Terverifikasi',
                'description' => 'Pot tanaman hias hasil cacahan dan press ulang plastik tutup botol warna-warni. Tahan air, ringan, dan cocok untuk kaktus atau tanaman meja kerja.',
                'art' => 'pot',
                'gallery' => [],
                'reviews' => [
                    [
                        'user' => 'nadia_green',
                        'rating' => 5,
                        'comment' => 'Motif bintik plastiknya estetik sekali, sangat cocok di meja belajar.',
                    ],
                ],
            ],
            4 => [
                'id' => 4,
                'name' => 'Lampu Hias Botol Kaca',
                'category' => 'Kreasi Jadi',
                'waste_type' => 'Botol Kaca Bekas',
                'price' => 45000,
                'discount_percent' => 10,
                'discount_min_qty' => 4,
                'stock' => 15,
                'sold' => 29,
                'rating' => 5.0,
                'review_count' => 7,
                'seller_name' => 'Kreator_Hijau',
                'seller_subtitle' => 'Penjual Produk Daur Ulang Terverifikasi',
                'description' => 'Lampu dekoratif hangat yang dibuat dari botol kaca daur ulang lengkap dengan penutup gabus dan lampu LED hemat energi untuk sudut kamar atau kafe.',
                'art' => 'lamp',
                'gallery' => [],
                'reviews' => [
                    [
                        'user' => 'rina_art',
                        'rating' => 5,
                        'comment' => 'Cahayanya hangat dan packing botol kacanya super aman.',
                    ],
                ],
            ],
        ];
    }

    private function resolveImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    private function mapDatabaseProduct(object $row, array $fallback): array
    {
        $rawImage = $row->image ?? $row->gambar ?? $row->thumbnail ?? null;
        $imageUrl = $this->resolveImageUrl($rawImage);

        return [
            'id' => $row->id ?? $fallback['id'],
            'name' => $row->name ?? $row->nama ?? $row->title ?? $fallback['name'],
            'category' => $row->category ?? $row->kategori ?? $fallback['category'],
            'waste_type' => $row->waste_type ?? $row->jenis_limbah ?? $fallback['waste_type'],
            'price' => (int) ($row->price ?? $row->harga ?? $fallback['price']),
            'discount_percent' => (int) ($row->discount_percent ?? $fallback['discount_percent']),
            'discount_min_qty' => (int) ($row->discount_min_qty ?? $fallback['discount_min_qty']),
            'stock' => (int) ($row->stock ?? $row->stok ?? $fallback['stock']),
            'sold' => (int) ($row->sold ?? $row->terjual ?? $fallback['sold']),
            'rating' => (float) ($row->rating ?? $fallback['rating']),
            'review_count' => (int) ($row->review_count ?? $fallback['review_count']),
            'seller_name' => $row->seller_name ?? $row->nama_toko ?? $row->store_name ?? $fallback['seller_name'],
            'seller_subtitle' => $fallback['seller_subtitle'],
            'description' => $row->description ?? $row->deskripsi ?? $fallback['description'],
            'art' => $fallback['art'],
            'gallery' => $imageUrl ? [$imageUrl] : [],
            'reviews' => $fallback['reviews'],
        ];
    }

    public function show($id)
    {
        $catalog = $this->sampleCatalog();
        $fallback = $catalog[(int) $id] ?? $catalog[1];
        $product = $fallback;
        $relatedProducts = collect($catalog)
            ->reject(fn ($item) => (string) $item['id'] === (string) $id)
            ->take(3)
            ->values()
            ->all();

   
        if (Schema::hasTable('products')) {
            $row = DB::table('products')->where('id', $id)->first();

            if ($row) {
                $product = $this->mapDatabaseProduct($row, $fallback);

                $otherRows = DB::table('products')
                    ->where('id', '!=', $id)
                    ->limit(3)
                    ->get();

                if ($otherRows->isNotEmpty()) {
                    $artCycle = ['tote', 'pot', 'lamp', 'paper'];
                    $mappedOthers = [];

                    foreach ($otherRows as $index => $other) {
                        $otherFallback = $catalog[$other->id] ?? array_merge(
                            $catalog[1],
                            ['art' => $artCycle[$index % count($artCycle)]]
                        );
                        $mappedOthers[] = $this->mapDatabaseProduct($other, $otherFallback);
                    }

                    $relatedProducts = $mappedOthers;
                }
            }
        }

        if (count($relatedProducts) < 3) {
            $existingIds = collect($relatedProducts)->pluck('id')->map(fn ($v) => (string) $v)->all();
            foreach ($catalog as $sample) {
                if ((string) $sample['id'] !== (string) $id && !in_array((string) $sample['id'], $existingIds, true)) {
                    $relatedProducts[] = $sample;
                }
                if (count($relatedProducts) >= 3) {
                    break;
                }
            }
        }

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
