<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'penghuni_id' => Penghuni::factory(),
            'kamar_id' => Kamar::factory(),
            'jenis' => 'sewa',
            'periode' => now()->toDateString(),
            'durasi_bulan' => 1,
            'amount' => 800000,
            'method' => 'transfer',
            'status' => 'pending',
            'due_date' => null,
            'paid_at' => null,
        ];
    }
}
