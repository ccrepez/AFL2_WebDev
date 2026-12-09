<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductFlavor;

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

        $slides = [];

        $flavors = ProductFlavor::with('product')
            ->whereNotNull('video')
            ->orderBy('id')
            ->get();

        foreach ($flavors as $flavor) {
            $slides[] = [
                'name' => $flavor->product->name.' '.$flavor->name,
                'note' => $flavor->video_note,
                'video' => $flavor->video,
                'slug' => $flavor->product->slug,
                'tone' => $flavor->product->accent,
            ];
        }

        foreach ($products->whereNotNull('video') as $product) {
            $slides[] = [
                'name' => $product->name,
                'note' => $product->video_note,
                'video' => $product->video,
                'slug' => $product->slug,
                'tone' => $product->accent,
            ];
        }

        return view('home', [
            'products' => $products,
            'galleries' => $galleries,
            'slides' => $slides,
        ]);
    }
}
