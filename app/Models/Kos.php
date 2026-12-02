<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos';

    protected $fillable = [
        'owner_id', 'name', 'category', 'village', 'address',
        'contact_masked', 'description', 'image_url', 'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function kamar()
    {
        return $this->hasMany(Kamar::class);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function categoryLabel(): string
    {
        return ucfirst($this->category);
    }

    public function minPriceLabel(): string
    {
        $min = $this->kamar_min_price ?? null;

        return $min === null
            ? 'Belum tersedia'
            : 'Rp '.number_format((int) $min, 0, ',', '.');
    }
}
