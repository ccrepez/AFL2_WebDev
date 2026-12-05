<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with(['sizes', 'flavors'])
            ->orderBy('sort_order')
            ->get();

        $galleries = Gallery::where('category', 'produk')
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('home', [
            'products' => $products,
            'favorites' => $this->favorites($products),
            'galleries' => $galleries,
        ]);
    }

    /**
     * Kartu "Favorit Kami" di beranda: tiap varian menunjuk ke produknya.
     */
    private function favorites($products)
    {
        $bySlug = $products->keyBy('slug');

        $cards = [
            ['slug' => 'soya-milk', 'name' => 'Soya Milk Original', 'note' => 'Gurih, lembut, rasa kedelai asli', 'image' => 'images/catalog/soya-original.jpg', 'tone' => 'cream', 'badge' => 'Terlaris'],
            ['slug' => 'soya-milk', 'name' => 'Soya Milk Strawberry', 'note' => 'Manis segar dengan aroma stroberi', 'image' => 'images/catalog/soya-strawberry.jpg', 'tone' => 'pink', 'badge' => 'Favorit'],
            ['slug' => 'aluna', 'name' => 'Aluna', 'note' => 'Sari kacang hijau dan almond', 'image' => 'images/catalog/aluna.jpg', 'tone' => 'olive', 'badge' => 'Bergizi'],
            ['slug' => 'jemi', 'name' => 'Jemi Jelly Milk', 'note' => 'Susu segar dengan jelly lembut', 'image' => 'images/catalog/jemi.jpg', 'tone' => 'sky', 'badge' => 'Isi jelly'],
        ];

        return collect($cards)
            ->filter(fn ($card) => $bySlug->has($card['slug']))
            ->map(fn ($card) => $card + ['product' => $bySlug[$card['slug']]])
            ->values();
    }
}
