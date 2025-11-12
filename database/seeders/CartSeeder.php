<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <-- Impor
use App\Models\Product; // <-- Impor
use App\Models\CartItem; // <-- Impor

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil semua pelanggan (bukan admin)
        $customers = User::where('is_admin', false)->get();

        // 2. Ambil semua produk
        $products = Product::all();

        // Jika tidak ada produk, hentikan seeder
        if ($products->isEmpty()) {
            $this->command->info('Tidak ada produk untuk ditambahkan ke keranjang.');
            return;
        }

        // 3. Isi keranjang untuk setiap pelanggan
        foreach ($customers as $customer) {
            // Beri 1 sampai 3 produk acak ke setiap pelanggan
            $randomProducts = $products->random(rand(1, 3));

            foreach ($randomProducts as $product) {
                // Masukkan ke keranjang
                CartItem::create([
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                    'quantity' => rand(1, 2), // Beli 1 atau 2
                ]);
            }
        }
    }
}