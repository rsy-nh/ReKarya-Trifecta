<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_picture',
        'eco_points',
        'language',
        'settings',
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['settings' => 'array'];

    public const DEFAULT_SETTINGS = [
        'zona_waktu' => 'Asia/Jakarta',
        'mata_uang' => 'IDR',
        'opsi_kemasan' => 'wadah_sendiri',
        'notif_status_pesanan' => true,
        'notif_promo_eco' => true,
        'notif_pesan' => true,
        'notif_newsletter' => false,
        'tampilkan_toko' => true,
        'two_factor_enabled' => false,
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->username;
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->profile_picture) return null;
        return str_starts_with($this->profile_picture, 'http') ? $this->profile_picture : asset($this->profile_picture);
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return array_merge(self::DEFAULT_SETTINGS, $this->settings ?? [])[$key] ?? $default;
    }
}
