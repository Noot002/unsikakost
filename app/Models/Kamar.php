<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $fillable = ['kos_id', 'number', 'type', 'price', 'facilities', 'status'];

    protected $casts = [
        'price' => 'integer',
    ];

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function isKosong(): bool
    {
        return $this->status === 'kosong';
    }

    public function priceLabel(): string
    {
        return $this->price === null
            ? 'Belum tersedia'
            : 'Rp '.number_format((int) $this->price, 0, ',', '.');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'kosong' => 'Kosong',
            'terisi' => 'Terisi',
            default => 'Belum tersedia',
        };
    }
}
