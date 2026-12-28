<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $table = 'user_settings';

    protected $fillable = [
        'user_id',
        'bahasa',
        'zona_waktu',
        'mata_uang',
        'opsi_kemasan',
        'notif_status_pesanan',
        'notif_promo_eco',
        'notif_pesan',
        'notif_newsletter',
        'tampilkan_toko',
        'two_factor_enabled',
    ];

    protected $casts = [
        'notif_status_pesanan' => 'boolean',
        'notif_promo_eco' => 'boolean',
        'notif_pesan' => 'boolean',
        'notif_newsletter' => 'boolean',
        'tampilkan_toko' => 'boolean',
        'two_factor_enabled' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}