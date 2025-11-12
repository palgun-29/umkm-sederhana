<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // <-- Impor model Anda

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gunakan ProductFactory untuk membuat 30 data produk
        Product::factory()->count(30)->create();
    }
}