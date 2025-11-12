<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction; // <-- Impor
use App\Models\User;        // <-- Impor
use App\Models\Product;     // <-- Impor

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua user yang BUKAN admin
        $customers = User::where('is_admin', false)->get();

        // Pastikan ada pelanggan DAN produk sebelum berjalan
        if ($customers->isEmpty() || Product::count() == 0) {
            $this->command->info('Membutuhkan user pelanggan dan produk untuk membuat transaksi dummy. Dibatalkan.');
            return;
        }

        // Buat 30 transaksi,
        // sebar secara acak ke pelanggan yang ada
        for ($i = 0; $i < 30; $i++) {
            Transaction::factory()->create([
                'user_id' => $customers->random()->id,
            ]);
        }
    }
}