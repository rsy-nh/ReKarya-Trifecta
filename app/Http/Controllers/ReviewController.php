<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function index(Request $request, int $id)
    {
        return $this->render($request, $id, false);
    }
    public function create(Request $request, int $id)
    {
        return $this->render($request, $id, true);
    }

    private function render(Request $request, int $id, bool $showForm)
    {
        $product = Product::with('seller:id,username,name')->findOrFail($id);
        $canPreview = Auth::check() && (Auth::id() === $product->user_id || Auth::user()->isAdmin());
        if (!$canPreview && ($product->status !== 'approved' || !$product->seller)) abort(404);

        $base = Review::where('product_id', $product->id);
        $totalReviews = (clone $base)->count();
        $avgRating = $totalReviews > 0 ? round((float) (clone $base)->avg('rating'), 1) : 0.0;
        $withPhotoCount = (clone $base)->whereNotNull('photos')->where('photos', '!=', '[]')->count();

        $rawCounts = (clone $base)->selectRaw('rating, COUNT(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $distribution = [];
        for ($s = 5; $s >= 1; $s--) {
            $c = (int) ($rawCounts[$s] ?? 0);
            $distribution[$s] = ['count' => $c, 'percent' => $totalReviews > 0 ? round(($c / $totalReviews) * 100) : 0];
        }

        $selectedRating = in_array((string) $request->query('rating'), ['1', '2', '3', '4', '5'], true) ? (int) $request->query('rating') : null;
        $hasPhoto = $request->boolean('foto');
        $sort = $request->query('sort', 'latest');

        $query = Review::with('user:id,username,profile_picture')->where('product_id', $product->id)
            ->when($selectedRating, fn($q) => $q->where('rating', $selectedRating))
            ->when($hasPhoto, fn($q) => $q->whereNotNull('photos')->where('photos', '!=', '[]'));

        $reviews = match ($sort) {
            'highest' => $query->orderByDesc('rating')->latest()->get(),
            'lowest' => $query->orderBy('rating')->latest()->get(),
            default => $query->latest()->get(),
        };

        $orderCode = null;
        $userReviewCount = 0;
        $userAvgRating = 0.0;
        $userHistory = collect();
        if (Auth::check()) {
            $uStats = Review::where('user_id', Auth::id());
            $userReviewCount = (clone $uStats)->count();
            $userAvgRating = $userReviewCount > 0 ? round((float) (clone $uStats)->avg('rating'), 1) : 0.0;
            $userHistory = Review::with('product:id,name')->where('user_id', Auth::id())->latest()->limit(3)->get();

            $purchased = TransactionItem::with('transaction:id,invoice_code,buyer_id')
                ->where('product_id', $product->id)
                ->whereHas('transaction', fn($q) => $q->where('buyer_id', Auth::id()))
                ->whereNotIn('id', Review::whereNotNull('transaction_item_id')->pluck('transaction_item_id'))
                ->latest()->first();
            $orderCode = $purchased?->transaction?->invoice_code;
        }

        return view('reviews', compact(
            'product',
            'reviews',
            'totalReviews',
            'avgRating',
            'distribution',
            'withPhotoCount',
            'selectedRating',
            'hasPhoto',
            'sort',
            'showForm',
            'orderCode',
            'userReviewCount',
            'userAvgRating',
            'userHistory'
        ));
    }

    public function store(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $user = Auth::user();
        if ($product->user_id === $user->id) return back()->with('error', 'Tidak dapat mengulas produk sendiri.');

        $unreviewedItem = TransactionItem::where('product_id', $product->id)
            ->whereHas('transaction', fn($q) => $q->where('buyer_id', $user->id))
            ->whereNotIn('id', Review::whereNotNull('transaction_item_id')->pluck('transaction_item_id'))
            ->latest()->first();

        if (!$unreviewedItem && Review::where('product_id', $product->id)->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Kamu sudah pernah menulis ulasan untuk produk ini.');
        }

        $data = $request->validate([
            'rating_quality' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_packaging' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_shipping' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', Rule::in(Review::TAGS)],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video' => ['nullable', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:20480'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $photoPaths = [];
        $videoPath = null;
        if ($request->hasFile('photos') || $request->hasFile('video')) {
            $dir = public_path('uploads/reviews');
            File::ensureDirectoryExists($dir);
            foreach ($request->file('photos', []) as $file) {
                $name = 'rev_' . time() . '_' . Str::random(8) . '.' . $file->extension();
                $file->move($dir, $name);
                $photoPaths[] = 'uploads/reviews/' . $name;
            }
            if ($request->hasFile('video')) {
                $file = $request->file('video');
                $name = 'vid_' . time() . '_' . Str::random(8) . '.' . $file->extension();
                $file->move($dir, $name);
                $videoPath = 'uploads/reviews/' . $name;
            }
        }

        $overall = (int) round(($data['rating_quality'] + $data['rating_packaging'] + $data['rating_shipping']) / 3);
        $ecoPoints = (!empty($photoPaths) || $videoPath) ? 50 : 20;

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'transaction_item_id' => $unreviewedItem?->id,
            'rating' => $overall,
            'rating_quality' => $data['rating_quality'],
            'rating_packaging' => $data['rating_packaging'],
            'rating_shipping' => $data['rating_shipping'],
            'comment' => trim($data['comment']),
            'tags' => $data['tags'] ?? [],
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'video' => $videoPath,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'eco_points' => $ecoPoints,
        ]);

        $user->increment('eco_points', $ecoPoints);
        return redirect()->route('products.reviews', $product->id)->with('success', "Ulasan terkirim! Kamu mendapat +{$ecoPoints} Poin Eco.");
    }

    public function helpful(Review $review)
    {
        $voted = session('helpful_reviews', []);
        if (in_array($review->id, $voted, true)) return back()->with('error', 'Kamu sudah menandai ulasan ini.');
        $review->increment('helpful_count');
        session(['helpful_reviews' => [...$voted, $review->id]]);
        return back()->with('success', 'Terima kasih atas penilaianmu.');
    }
}
