<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Soya Milk',
            'slug' => 'soya-milk',
            'tagline' => 'Susu kedelai pilihan',
            'description' => 'Susu kedelai olahan sendiri dalam kemasan botol. Tersedia dalam tiga pilihan rasa: original, strawberry, dan chocolate.',
            'image' => 'images/catalog/soya-milk.jpg',
            'accent' => 'mustard',
            'sort_order' => 1,
        ]);

        Product::create([
            'name' => 'Aluna',
            'slug' => 'aluna',
            'tagline' => 'Sari kacang hijau + kacang almond',
            'description' => 'Perpaduan sari kacang hijau dan kacang almond yang bergizi. Tanpa pengawet dan menggunakan 100% gula asli.',
            'image' => 'images/catalog/aluna.jpg',
            'accent' => 'olive',
            'sort_order' => 2,
            'video' => 'videos/aluna.mp4',
            'video_note' => 'Sari kacang hijau dan almond',
        ]);

        Product::create([
            'name' => 'Jemi',
            'slug' => 'jemi',
            'tagline' => 'Jelly milk',
            'description' => 'Susu segar dengan potongan jelly lembut, dikemas dalam botol satu liter.',
            'image' => 'images/catalog/jemi.jpg',
            'accent' => 'sky',
            'sort_order' => 3,
        ]);
    }
}
