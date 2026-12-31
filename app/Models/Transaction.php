<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_code',
        'buyer_id',
        'subtotal',
        'discount_amount',
        'packaging_option',
        'packaging_fee',
        'eco_points_used',
        'eco_points_earned',
        'total_amount',
        'payment_method',
        'status',
    ];

    public const PAYMENT_METHODS = ['qris' => 'QRIS', 'transfer' => 'Transfer Bank', 'tunai' => 'Tunai'];
    public const PACKAGING_OPTIONS = [
        'wadah_sendiri' => ['label' => 'Wadah Sendiri (Gratis, +10 Poin Eco)', 'fee' => 0, 'points' => 10],
        'kardus_daur_ulang' => ['label' => 'Kardus Daur Ulang (+Rp 3.000)', 'fee' => 3000, 'points' => 0],
    ];

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
