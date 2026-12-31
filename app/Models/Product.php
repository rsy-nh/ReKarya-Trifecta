<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'category',
        'waste_type',
        'price',
        'discount_percent',
        'discount_min_qty',
        'stock',
        'sold_count',
        'image',
        'gallery',
        'status',
        'admin_note',
    ];

    protected $casts = ['gallery' => 'array', 'price' => 'decimal:2'];

    public const CATEGORIES = ['bahan_olahan' => 'Bahan Olahan', 'kreasi_jadi' => 'Kreasi Jadi'];
    public const WASTE_TYPES = ['Plastik', 'Kertas & Karton', 'Kain Perca', 'Kaca & Logam', 'Kayu & Organik'];

    // Aturan diskon default berdasarkan kategori produk
    public const DEFAULT_DISCOUNTS = [
        'bahan_olahan' => ['percent' => 10, 'min_qty' => 5],
        'kreasi_jadi' => ['percent' => 5, 'min_qty' => 3],
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;
        return str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
    }

    public function getAllImagesAttribute(): array
    {
        $list = $this->image ? [$this->image_url] : [];
        foreach ($this->gallery ?? [] as $path) {
            if ($path) {
                $url = str_starts_with($path, 'http') ? $path : asset($path);
                if (!in_array($url, $list, true)) $list[] = $url;
            }
        }
        return $list;
    }

    public function discountRule(): array
    {
        $def = self::DEFAULT_DISCOUNTS[$this->category] ?? ['percent' => 0, 'min_qty' => 0];
        return [
            'percent' => $this->discount_percent > 0 ? (int) $this->discount_percent : $def['percent'],
            'min_qty' => $this->discount_min_qty > 0 ? (int) $this->discount_min_qty : $def['min_qty'],
        ];
    }

    public function calculateDiscount(int $qty): float
    {
        $rule = $this->discountRule();
        if ($rule['percent'] > 0 && $rule['min_qty'] > 0 && $qty >= $rule['min_qty']) {
            return round(((float) $this->price * $qty) * ($rule['percent'] / 100), 2);
        }
        return 0;
    }
}
