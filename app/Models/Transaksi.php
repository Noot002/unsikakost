<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'penghuni_id', 'kamar_id', 'jenis', 'periode', 'durasi_bulan',
        'amount', 'method', 'status', 'due_date', 'paid_at',
    ];

    protected $casts = [
        'periode' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'amount' => 'integer',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function jenisLabel(): string
    {
        return ucfirst($this->jenis);
    }

    public function amountLabel(): string
    {
        return 'Rp '.number_format((int) $this->amount, 0, ',', '.');
    }
}
