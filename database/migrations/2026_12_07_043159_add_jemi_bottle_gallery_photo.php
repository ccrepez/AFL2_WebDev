<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $jemi = DB::table('products')->where('slug', 'jemi')->first();

        if (! $jemi) {
            return;
        }

        DB::table('galleries')
            ->where('image', 'images/catalog/gallery/jemi-1000ml-with-ultra-milk.jpg')
            ->update(['title' => 'Jemi Jelly Milk 1000 ml']);

        $exists = DB::table('galleries')->where('image', 'images/catalog/gallery/jemi-bottle.jpg')->exists();

        if (! $exists) {
            DB::table('galleries')->insert([
                'product_id' => $jemi->id,
                'title' => 'Jemi Jelly Milk ukuran kecil',
                'category' => 'produk',
                'image' => 'images/catalog/gallery/jemi-bottle.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('galleries')->where('image', 'images/catalog/gallery/jemi-bottle.jpg')->delete();
    }
};
