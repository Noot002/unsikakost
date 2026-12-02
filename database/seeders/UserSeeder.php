<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin UnsikaKost', 'email' => 'admin@unsikakost.test', 'role' => 'admin'],
            ['name' => 'Pemilik Kos Satu', 'email' => 'pemilik1@unsikakost.test', 'role' => 'pemilik'],
            ['name' => 'Pemilik Kos Dua', 'email' => 'pemilik2@unsikakost.test', 'role' => 'pemilik'],
            ['name' => 'Mahasiswa Demo', 'email' => 'mahasiswa@unsikakost.test', 'role' => 'mahasiswa'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'password' => Hash::make('password'),
                    'phone' => null,
                ],
            );
        }
    }
}
