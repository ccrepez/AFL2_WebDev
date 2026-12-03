<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $poster = Gallery::where('category', 'poster')->first();

        $galleries = Gallery::where('category', 'produk')
            ->where('title', 'like', '%' . $search . '%')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('gallery', [
            'poster' => $poster,
            'galleries' => $galleries,
            'search' => $search,
        ]);
    }
}
