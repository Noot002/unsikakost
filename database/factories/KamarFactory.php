<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\Kos;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kamar>
 */
class KamarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kos_id' => Kos::factory(),
            'number' => 'K-'.fake()->unique()->numberBetween(1, 999),
            'type' => fake()->randomElement(['single', 'double', 'exclusive']),
            'price' => 800000,
            'facilities' => 'Kasur, lemari, WiFi',
            'status' => 'kosong',
        ];
    }
}
