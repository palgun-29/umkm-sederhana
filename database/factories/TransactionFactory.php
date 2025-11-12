<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product; // <-- Impor

class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // user_id akan diisi oleh Seeder
            'total_price' => 0, // Akan dihitung di 'afterCreating'
            'status' => $this->faker->randomElement(['completed', 'pending', 'cancelled']),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'), // Buat data historis
        ];
    }

    /**
     * Konfigurasi factory setelah model dibuat.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Transaction $transaction) {

            // Cek jika produk ada
            if (Product::count() == 0) {
                return; // Hentikan jika tidak ada produk
            }

            // Ambil 1 sampai 5 produk acak
            $products = Product::inRandomOrder()->take(rand(1, 5))->get();
            $totalPrice = 0;

            foreach ($products as $product) {
                $quantity = rand(1, 3);
                $price = $product->price;
                $totalPrice += $price * $quantity;

                // Buat detail transaksinya
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price, // Simpan harga saat dibeli
                ]);
            }

            // Update total harga di transaksi utamanya
            $transaction->total_price = $totalPrice;
            $transaction->save();
        });
    }
}