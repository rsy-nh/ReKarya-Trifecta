<?php

namespace App\Http\Controllers;

use App\Models\ProductReview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductReviewController extends Controller
{
    private function sampleCatalog(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Kertas Daur Ulang A4 (20 lbr)',
                'raw_category' => 'bahan_olahan',
                'price' => 25000,
                'seller_name' => 'Toko_EcoCraft',
                'art' => 'paper',
                'image' => null,
            ],
            2 => [
                'id' => 2,
                'name' => 'Tas Tote Kain Perca Denim',
                'raw_category' => 'kreasi_jadi',
                'price' => 55000,
                'seller_name' => 'Kreator_Hijau',
                'art' => 'tote',
                'image' => null,
            ],
            3 => [
                'id' => 3,
                'name' => 'Pot Tanaman Plastik Olahan',
                'raw_category' => 'bahan_olahan',
                'price' => 18000,
                'seller_name' => 'Perca_Lestari',
                'art' => 'pot',
                'image' => null,
            ],
            4 => [
                'id' => 4,
                'name' => 'Lampu Hias Botol Kaca',
                'raw_category' => 'kreasi_jadi',
                'price' => 45000,
                'seller_name' => 'Kreator_Hijau',
                'art' => 'lamp',
                'image' => null,
            ],
        ];
    }

    private function sampleReviews(): array
    {
        return [
            [
                'id' => 'sample-1',
                'name' => 'ahmad_eco',
                'rating' => 5,
                'comment' => 'Tekstur kertasnya bagus, rapi, dan cocok sekali untuk undangan cetak maupun proyek jurnal ramah lingkungan.',
                'tags' => ['Kualitas Bagus', 'Sesuai Deskripsi'],
                'photo' => null,
                'date_label' => '24 Des 2026',
                'timestamp' => Carbon::create(2026, 12, 24)->timestamp,
                'helpful_count' => 6,
                'verified' => true,
            ],
            [
                'id' => 'sample-2',
                'name' => 'siti_kreasi',
                'rating' => 5,
                'comment' => 'Pengemasan aman pakai kardus daur ulang dan datang tepat waktu. Pasti pesan lagi untuk tugas berikutnya.',
                'tags' => ['Kemasan Rapi & Eco', 'Pengiriman Cepat'],
                'photo' => null,
                'date_label' => '18 Des 2026',
                'timestamp' => Carbon::create(2026, 12, 18)->timestamp,
                'helpful_count' => 4,
                'verified' => true,
            ],
            [
                'id' => 'sample-3',
                'name' => 'b***i',
                'rating' => 4,
                'comment' => 'Warna kertas krem alaminya estetik. Ada sedikit variasi ketebalan antar lembar, tetapi tetap wajar untuk produk daur ulang.',
                'tags' => ['Kualitas Bagus'],
                'photo' => null,
                'date_label' => '11 Des 2026',
                'timestamp' => Carbon::create(2026, 12, 11)->timestamp,
                'helpful_count' => 2,
                'verified' => true,
            ],
        ];
    }

    private function sampleUserHistory(): array
    {
        return [
            [
                'product_name' => 'Tas Tote Kain Perca Denim',
                'rating' => 5,
                'date_label' => '20 Des 2026',
                'tag_label' => 'Kemasan Rapi & Eco',
                'comment' => 'Jahitannya rapi dan motif kain percanya unik, sesuai dengan foto di halaman produk.',
            ],
            [
                'product_name' => 'Pot Tanaman Plastik Olahan',
                'rating' => 4,
                'date_label' => '12 Des 2026',
                'tag_label' => 'Kualitas Bagus',
                'comment' => 'Bahannya tebal dan kokoh untuk tanaman kecil di meja belajar. Pengiriman juga aman.',
            ],
        ];
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    private function maskName(string $name): string
    {
        $clean = trim($name);
        if (mb_strlen($clean) <= 2) {
            return mb_substr($clean, 0, 1) . '***';
        }

        return mb_substr($clean, 0, 1) . '***' . mb_substr($clean, -1);
    }

    private function getProductData($id): array
    {
        $catalog = $this->sampleCatalog();
        $fallback = $catalog[(int) $id] ?? $catalog[1];
        $product = $fallback;

        if (Schema::hasTable('products')) {
            $row = DB::table('products')->where('id', $id)->first();
            if ($row) {
                $rawCategory = $row->category ?? $row->kategori ?? $fallback['raw_category'];
                $rawImage = $row->image ?? $row->gambar ?? $row->thumbnail ?? null;

                $product = [
                    'id' => $row->id ?? $id,
                    'name' => $row->name ?? $row->nama ?? $row->title ?? $fallback['name'],
                    'raw_category' => $rawCategory,
                    'price' => (int) ($row->price ?? $row->harga ?? $fallback['price']),
                    'seller_name' => $row->seller_name ?? $row->nama_toko ?? $row->store_name ?? $fallback['seller_name'],
                    'art' => $fallback['art'],
                    'image' => $this->resolveMediaUrl($rawImage),
                ];
            }
        }

        $product['category'] = Str::headline($product['raw_category']);

        return $product;
    }

    public function index(Request $request, $id)
    {
        $product = $this->getProductData($id);
        $allReviews = [];
        $usingSample = false;

        if (Schema::hasTable('product_reviews')) {
            $rows = ProductReview::with('user')
                ->where('product_id', $id)
                ->latest()
                ->get();

            foreach ($rows as $row) {
                $displayName = $row->reviewer_name ?: ($row->user->name ?? 'Pengguna ReKarya');
                if ($row->is_anonymous) {
                    $displayName = $this->maskName($displayName);
                }

                $createdAt = $row->created_at ?? now();
                $firstPhoto = $row->photo ?: ($row->photos[0] ?? null);

                $allReviews[] = [
                    'id' => $row->id,
                    'name' => $displayName,
                    'rating' => (int) $row->rating,
                    'comment' => $row->comment,
                    'tags' => is_array($row->tags) ? $row->tags : [],
                    'photo' => $firstPhoto ? $this->resolveMediaUrl($firstPhoto) : null,
                    'date_label' => $createdAt->locale('id')->translatedFormat('d M Y'),
                    'timestamp' => $createdAt->timestamp,
                    'helpful_count' => (int) $row->helpful_count,
                    'verified' => true,
                ];
            }
        }

        if (empty($allReviews)) {
            $allReviews = $this->sampleReviews();
            $usingSample = true;
        }

        $totalReviews = count($allReviews);
        $avgRating = $totalReviews > 0
            ? round(collect($allReviews)->avg('rating'), 1)
            : 0.0;

        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = collect($allReviews)->where('rating', $star)->count();
            $distribution[$star] = [
                'count' => $count,
                'percent' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $withPhotoCount = collect($allReviews)->filter(fn ($r) => !empty($r['photo']))->count();

        $selectedRating = $request->query('rating');
        $hasPhoto = $request->boolean('foto');
        $sort = $request->query('sort', 'latest');

        $filtered = collect($allReviews);

        if (in_array((string) $selectedRating, ['1', '2', '3', '4', '5'], true)) {
            $filtered = $filtered->where('rating', (int) $selectedRating);
        } else {
            $selectedRating = null;
        }

        if ($hasPhoto) {
            $filtered = $filtered->filter(fn ($r) => !empty($r['photo']));
        }

        $reviews = match ($sort) {
            'highest' => $filtered->sortByDesc('rating')->values()->all(),
            'lowest' => $filtered->sortBy('rating')->values()->all(),
            default => $filtered->sortByDesc('timestamp')->values()->all(),
        };

        $availableTags = [
            'Sesuai Deskripsi',
            'Kemasan Rapi & Eco',
            'Kualitas Bagus',
            'Pengiriman Cepat',
            'Harga Terjangkau',
        ];

        return view('products.reviews', compact(
            'product',
            'reviews',
            'totalReviews',
            'avgRating',
            'distribution',
            'withPhotoCount',
            'selectedRating',
            'hasPhoto',
            'sort',
            'availableTags',
            'usingSample'
        ));
    }

    public function create($id)
    {
        $product = $this->getProductData($id);
        $user = Auth::user();
        $maskedUserName = $this->maskName($user?->name ?? 'pengguna');
        $orderCode = 'RK-' . now()->format('Ymd') . '-' . str_pad((string) $id, 2, '0', STR_PAD_LEFT);

        $availableTags = [
            'Sesuai Deskripsi',
            'Kemasan Rapi & Eco',
            'Kualitas Bagus',
            'Pengiriman Cepat',
            'Harga Terjangkau',
        ];

        $userHistory = [];
        $userReviewCount = 0;
        $userAvgRating = 0.0;
        $usingSampleHistory = false;

        if ($user && Schema::hasTable('product_reviews')) {
            $allUserReviews = ProductReview::where('user_id', $user->id)
                ->latest()
                ->get();

            $userReviewCount = $allUserReviews->count();
            $userAvgRating = $userReviewCount > 0
                ? round($allUserReviews->avg('rating'), 1)
                : 0.0;

            $catalog = $this->sampleCatalog();
            $productIds = $allUserReviews->pluck('product_id')->unique()->values();
            $productNames = [];

            if ($productIds->isNotEmpty() && Schema::hasTable('products')) {
                $rows = DB::table('products')->whereIn('id', $productIds)->get();
                foreach ($rows as $row) {
                    $productNames[$row->id] = $row->name ?? $row->nama ?? $row->title ?? null;
                }
            }

            foreach ($allUserReviews->take(3) as $row) {
                $name = $productNames[$row->product_id]
                    ?? ($catalog[(int) $row->product_id]['name'] ?? ('Produk #' . $row->product_id));
                $createdAt = $row->created_at ?? now();

                $userHistory[] = [
                    'product_name' => $name,
                    'rating' => (int) $row->rating,
                    'date_label' => $createdAt->locale('id')->translatedFormat('d M Y'),
                    'tag_label' => is_array($row->tags) && count($row->tags) ? $row->tags[0] : 'Ulasan Produk',
                    'comment' => $row->comment,
                ];
            }
        }

        if (empty($userHistory)) {
            $userHistory = $this->sampleUserHistory();
            $usingSampleHistory = true;
        }

        return view('products.create-review', compact(
            'product',
            'orderCode',
            'maskedUserName',
            'availableTags',
            'userHistory',
            'userReviewCount',
            'userAvgRating',
            'usingSampleHistory'
        ));
    }

    public function store(Request $request, $id)
    {
        if (!Schema::hasTable('product_reviews')) {
            return back()->with('error', 'Tabel product_reviews belum dibuat. Jalankan php artisan migrate terlebih dahulu.');
        }

        $hasSplitRatings = $request->hasAny(['rating_quality', 'rating_packaging', 'rating_shipping']);

        $rules = [
            'comment' => 'required|string|min:5|max:1000',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:40',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/quicktime|max:20480',
            'is_anonymous' => 'nullable|boolean',
        ];

        if ($hasSplitRatings) {
            $rules['rating_quality'] = 'required|integer|min:1|max:5';
            $rules['rating_packaging'] = 'required|integer|min:1|max:5';
            $rules['rating_shipping'] = 'required|integer|min:1|max:5';
        } else {
            $rules['rating'] = 'required|integer|min:1|max:5';
        }

        $validated = $request->validate($rules, [
            'rating.required' => 'Silakan pilih rating bintang terlebih dahulu.',
            'rating_quality.required' => 'Silakan beri penilaian kualitas produk.',
            'rating_packaging.required' => 'Silakan beri penilaian kemasan ramah lingkungan.',
            'rating_shipping.required' => 'Silakan beri penilaian kecepatan pengiriman.',
            'comment.required' => 'Komentar ulasan tidak boleh kosong.',
            'comment.min' => 'Komentar ulasan minimal 5 karakter.',
            'photo.image' => 'File lampiran harus berupa gambar (JPG, PNG, atau WebP).',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photos.max' => 'Maksimal 5 foto per ulasan.',
            'photos.*.image' => 'Semua file foto harus berformat JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
            'video.mimetypes' => 'Video harus berformat MP4, WebM, atau MOV.',
            'video.max' => 'Ukuran video maksimal 20 MB.',
        ]);

        if ($hasSplitRatings) {
            $ratingQuality = (int) $validated['rating_quality'];
            $ratingPackaging = (int) $validated['rating_packaging'];
            $ratingShipping = (int) $validated['rating_shipping'];
            $overallRating = (int) round(($ratingQuality + $ratingPackaging + $ratingShipping) / 3);
        } else {
            $overallRating = (int) $validated['rating'];
            $ratingQuality = $overallRating;
            $ratingPackaging = $overallRating;
            $ratingShipping = $overallRating;
        }

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photoPaths[] = $file->store('reviews', 'public');
            }
        } elseif ($request->hasFile('photo')) {
            $photoPaths[] = $request->file('photo')->store('reviews', 'public');
        }

        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('reviews/videos', 'public');
        }

        $hasMedia = !empty($photoPaths) || !empty($videoPath);
        $ecoPoints = $hasMedia ? 50 : 20;

        $user = Auth::user();

        ProductReview::create([
            'product_id' => (int) $id,
            'user_id' => $user?->id,
            'reviewer_name' => $user?->name ?? 'Pengguna ReKarya',
            'rating' => $overallRating,
            'rating_quality' => $ratingQuality,
            'rating_packaging' => $ratingPackaging,
            'rating_shipping' => $ratingShipping,
            'comment' => trim($validated['comment']),
            'tags' => $validated['tags'] ?? [],
            'photo' => $photoPaths[0] ?? null,
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'video' => $videoPath,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'eco_points' => $ecoPoints,
        ]);

        if ($hasSplitRatings) {
            return redirect()
                ->route('products.reviews.create', $id)
                ->with('success', "Terima kasih! Ulasan Anda berhasil dikirim dan Anda memperoleh +{$ecoPoints} Poin Eco.");
        }

        return redirect()
            ->route('products.reviews', $id)
            ->with('success', "Terima kasih! Ulasan Anda berhasil dikirim (+{$ecoPoints} Poin Eco).");
    }
}
