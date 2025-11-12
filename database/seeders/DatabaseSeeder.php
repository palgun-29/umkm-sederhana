<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Jalankan Seeder Produk (30 produk)
        // 2. Jalankan Seeder User (1 admin, 10 pelanggan)
        // 3. Jalankan Seeder Keranjang (tergantung produk & user)
        $this->call([
            ProductSeeder::class,
            UserSeeder::class,
            CartSeeder::class, // <-- WAJIB dijalankan terakhir
            TransactionSeeder::class,
        ]);
    }
}