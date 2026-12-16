<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Croissant Sakura', 'Roti', 'Croissant mentega berlapis dengan taburan kelopak sakura manis. Renyah di luar, lembut di dalam.', 18000, '🥐', 'Best Seller'],
            ['Roti Sobek Coklat', 'Roti', 'Roti sobek lembut isi coklat lumer, cocok untuk sarapan keluarga.', 25000, '🍞', null],
            ['Shokupan Susu', 'Roti', 'Roti tawar Jepang super lembut dengan susu segar pilihan.', 22000, '🥖', 'Baru'],
            ['Donat Strawberry Glaze', 'Roti', 'Donat empuk dengan glaze stroberi pink dan sprinkle warna-warni.', 12000, '🍩', null],
            ['Cheesecake Sakura', 'Kue', 'Cheesecake lembut rasa sakura dengan dasar biskuit coklat.', 35000, '🍰', 'Best Seller'],
            ['Strawberry Shortcake', 'Kue', 'Kue spons lembut, krim vanila, dan stroberi segar berlapis.', 42000, '🍓', null],
            ['Chocolate Fudge Cake', 'Kue', 'Kue coklat pekat dengan lapisan fudge coklat asli.', 38000, '🎂', null],
            ['Cupcake Vanilla Cloud', 'Kue', 'Cupcake vanila dengan buttercream pink ala awan sakura.', 15000, '🧁', 'Baru'],
            ['Cookies Coklat Klasik', 'Kue Kering', 'Kue kering coklat renyah dengan potongan dark chocolate.', 20000, '🍪', null],
            ['Shortbread Sakura', 'Kue Kering', 'Shortbread butter wangi dengan cetakan bunga sakura.', 24000, '🌸', null],
            ['Matcha Latte', 'Minuman', 'Minuman matcha hangat dengan susu creamy, pahit manis seimbang.', 16000, '🍵', null],
            ['Strawberry Milk', 'Minuman', 'Susu stroberi segar homemade, manis lembut dan dingin.', 14000, '🥤', null],
        ];

        foreach ($products as $i => [$name, $category, $desc, $price, $art, $badge]) {
            Product::updateOrCreate(
                ['slug' => str($name)->slug()],
                [
                    'name' => $name,
                    'category' => $category,
                    'description' => $desc,
                    'price' => $price,
                    'pixel_art' => $art,
                    'badge' => $badge,
                    'is_available' => true,
                ]
            );
        }
    }
}
