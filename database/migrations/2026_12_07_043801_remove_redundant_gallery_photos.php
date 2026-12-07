<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Hapus foto galeri lama yang produk/rasanya sudah punya foto katalog baru.
     */
    public function up(): void
    {
        DB::table('galleries')->whereIn('image', [
            'images/catalog/gallery/three-sizes-original.jpg',
            'images/catalog/gallery/three-sizes-strawberry.jpg',
            'images/catalog/gallery/original-and-strawberry-pair.jpg',
            'images/catalog/gallery/strawberry-250ml-and-original-500ml.jpg',
            'images/catalog/gallery/jemi-three-bottles-ultra-milk.jpg',
            'images/catalog/gallery/jemi-hari-raya-gift-bag.jpg',
            'images/catalog/gallery/full-lineup.jpg',
        ])->delete();
    }

    public function down(): void
    {
        //
    }
};
