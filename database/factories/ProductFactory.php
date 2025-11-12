<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * [BARU] Daftar produk yang sudah dipasangkan antara nama dan gambarnya.
     * Pastikan nama file di 'image_path' SAMA PERSIS dengan 
     * nama file Anda di folder 'public/images/'.
     */
    private static $products = [
        ['name' => 'Original', 'image' => 'images/original.jpg'],
        ['name' => 'Pedas', 'image' => 'images/pedas.png'],
        ['name' => 'Balado', 'image' => 'images/balado.jpg'],
        ['name' => 'Keju Manis', 'image' => 'images/keju.jpg'],
        ['name' => 'Jagung Bakar', 'image' => 'images/jagung manis.jpg'],
        ['name' => 'Sapi Panggang', 'image' => 'images/sapi panggang.png'],
        ['name' => 'Pedas Daun Jeruk', 'image' => 'images/pedas daun jeruk.png'],
        ['name' => 'Rumput Laut', 'image' => 'images/rumput laut.jpg'],
        ['name' => 'Extra Pedas', 'image' => 'images/extra pedas.png'],
        ['name' => 'Asin Gurih', 'image' => 'images/asin gurih.png'],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Ambil 1 data produk (yang sudah berisi nama & image) secara acak
        $productData = $this->faker->randomElement(self::$products);

        return [
            // [PERBAIKAN NAMA]
            'name' => 'Keripik Singkong ' . $productData['name'],

            'description' => 'Keripik singkong renyah buatan UMKM lokal.',
            'price' => $this->faker->numberBetween(10, 30) * 1000,
            'stock' => $this->faker->numberBetween(20, 100),

            // [PERBAIKAN GAMBAR]
            // Gunakan 'image_url' (sesuai Blade Anda)
            'image_url' => $productData['image'],
        ];
    }
}