<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $table = 'product_reviews';

    protected $fillable = [
        'product_id',
        'user_id',
        'reviewer_name',
        'rating',
        'rating_quality',
        'rating_packaging',
        'rating_shipping',
        'comment',
        'tags',
        'photo',
        'photos',
        'video',
        'is_anonymous',
        'helpful_count',
        'eco_points',
    ];

    protected $casts = [
        'tags' => 'array',
        'photos' => 'array',
        'is_anonymous' => 'boolean',
        'rating' => 'integer',
        'rating_quality' => 'integer',
        'rating_packaging' => 'integer',
        'rating_shipping' => 'integer',
        'helpful_count' => 'integer',
        'eco_points' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
