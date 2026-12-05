<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Arahkan foto produk dan galeri bawaan ke versi katalog yang sudah diedit.
     */
    public function up(): void
    {
        $products = [
            'soya-milk' => 'images/catalog/soya-milk.jpg',
            'aluna' => 'images/catalog/aluna.jpg',
            'jemi' => 'images/catalog/jemi.jpg',
        ];

        foreach ($products as $slug => $image) {
            DB::table('products')->where('slug', $slug)->update(['image' => $image]);
        }

        // Foto Jemi sekarang berlatar biru, jadi aksennya ikut biru
        DB::table('products')->where('slug', 'jemi')->update(['accent' => 'sky']);

        DB::table('galleries')->where('image', 'like', 'images/products/%')->get()
            ->each(function ($gallery) {
                $name = pathinfo($gallery->image, PATHINFO_FILENAME);

                DB::table('galleries')->where('id', $gallery->id)
                    ->update(['image' => "images/catalog/gallery/{$name}.jpg"]);
            });
    }

    public function down(): void
    {
        //
    }
};
