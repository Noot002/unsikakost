<?php

namespace Database\Seeders;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Seeder;

class KosSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/kos.csv');

        if (! is_file($path)) {
            $this->command?->warn('CSV kos tidak ditemukan: '.$path);

            return;
        }

        $owners = User::where('role', 'pemilik')->orderBy('id')->pluck('id')->values();

        if ($owners->isEmpty()) {
            $this->command?->warn('Akun pemilik belum tersedia. Jalankan UserSeeder lebih dulu.');

            return;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        $index = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            $name = trim((string) ($data['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            Kos::updateOrCreate(
                ['name' => $name, 'address' => $data['address']],
                [
                    'owner_id' => $owners[$index % $owners->count()],
                    'category' => $data['category'],
                    'village' => $data['village'],
                    'contact_masked' => '08xx-xxxx-xxxx',
                    'description' => null,
                    'verified_at' => now(),
                ],
            );

            $index++;
        }

        fclose($handle);
    }
}
