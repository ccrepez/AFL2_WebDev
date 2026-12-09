<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductFlavor;
use Illuminate\Database\Seeder;

class ProductFlavorSeeder extends Seeder
{
    public function run(): void
    {
        $soya = Product::where('slug', 'soya-milk')->first();

        ProductFlavor::create([
            'product_id' => $soya->id,
            'name' => 'Original',
            'video' => 'videos/soya-original.mp4',
            'video_note' => 'Gurih, lembut, rasa kedelai asli',
        ]);
        ProductFlavor::create([
            'product_id' => $soya->id,
            'name' => 'Strawberry',
            'video' => 'videos/soya-strawberry.mp4',
            'video_note' => 'Manis segar dengan aroma stroberi',
        ]);
        ProductFlavor::create(['product_id' => $soya->id, 'name' => 'Chocolate']);
    }
}
