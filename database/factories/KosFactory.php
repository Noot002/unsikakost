<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kos>
 */
class KosFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => User::factory()->pemilik(),
            'name' => 'Kos '.fake()->unique()->streetName(),
            'category' => fake()->randomElement(['umum', 'putra', 'putri']),
            'village' => fake()->randomElement(['Sirnabaya', 'Puseurjaya', 'Telukjambe', 'Sukaharja']),
            'address' => fake()->address(),
            'contact_masked' => '08xx-xxxx-xxxx',
            'description' => null,
            'image_url' => null,
            'verified_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['verified_at' => null]);
    }
}
