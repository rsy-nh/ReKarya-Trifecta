<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'transaction_item_id',
        'rating',
        'rating_quality',
        'rating_packaging',
        'rating_shipping',
        'comment',
        'tags',
        'photos',
        'video',
        'is_anonymous',
        'helpful_count',
        'eco_points',
    ];

    protected $casts = ['tags' => 'array', 'photos' => 'array', 'is_anonymous' => 'boolean'];

    public const TAGS = [
        'Sesuai Deskripsi',
        'Kemasan Rapi & Eco',
        'Kualitas Bagus',
        'Pengiriman Cepat',
        'Harga Terjangkau',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getReviewerDisplayNameAttribute(): string
    {
        $raw = trim($this->user?->username ?? 'Pengguna ReKarya');
        if (!$this->is_anonymous) return $raw;
        return mb_strlen($raw) <= 2 ? mb_substr($raw, 0, 1) . '***' : mb_substr($raw, 0, 1) . '***' . mb_substr($raw, -1);
    }

    public function getIsVerifiedAttribute(): bool
    {
        return $this->transaction_item_id !== null;
    }
}
