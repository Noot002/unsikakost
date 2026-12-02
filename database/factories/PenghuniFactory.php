<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penghuni>
 */
class PenghuniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => fake()->name(),
            'nik' => fake()->unique()->numerify('################'),
            'phone' => fake()->numerify('08##########'),
            'kamar_id' => Kamar::factory(),
        ];
    }
}
