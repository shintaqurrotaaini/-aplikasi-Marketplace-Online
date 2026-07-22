<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        // Buat Akun Pembeli (Opsional)
        User::create([
            'name'     => 'Pembeli Demo',
            'email'    => 'pembeli@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);
    }
}