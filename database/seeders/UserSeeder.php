<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        // ======================
        // ADMIN
        // ======================
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'photo' => null,
            'email_verified_at' => now(),
        ]);

        // ======================
        // MAHASISWA
        // ======================
        User::create([
            'name' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@kampus.ac.id',
            'password' => Hash::make('mahasiswa123'),
            'role' => 'mahasiswa',
            'photo' => null,
            'email_verified_at' => now(),
        ]);
    }
}
