<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <-- Impor
use Illuminate\Support\Facades\Hash; // <-- Impor

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat 1 Akun Admin (agar Anda tidak perlu Tinker lagi)
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'), // Password-nya adalah '123456'
            'is_admin' => true, // <-- Menjadikan ini admin
        ]);

        // 2. Buat 30 Akun Pelanggan (menggunakan factory)
        User::factory()->count(30)->create();
    }
}