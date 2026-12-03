<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function manage()
    {
        $galleries = Gallery::with('product')
            ->where('category', 'produk')
            ->orderBy('id')
            ->get();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
        ]);
    }

    public function create()
    {
        $products = Product::orderBy('sort_order')->get();

        return view('admin.galleries.create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
        ], [
            'product_id.required' => 'Pilih produk terkait.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 255 karakter.',
            'image.required' => 'Pilih gambar yang akan diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data['category'] = 'produk';
        $data['image'] = $request->file('image')
            ->store('galleries', 'public');

        Gallery::create($data);

        return redirect('/admin/galeri')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        $products = Product::orderBy('sort_order')->get();

        return view('admin.galleries.edit', [
            'gallery' => $gallery,
            'products' => $products,
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ], [
            'product_id.required' => 'Pilih produk terkait.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 255 karakter.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gallery->product_id = $data['product_id'];
        $gallery->title = $data['title'];
        $gallery->save();

        if ($request->hasFile('image')) {
            $old = $gallery->image;
            $gallery->image = $request->file('image')
                ->store('galleries', 'public');
            $gallery->save();
            if ($old) Storage::disk('public')->delete($old);
        }

        return redirect('/admin/galeri')->with('success', 'Foto berhasil diubah.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect('/admin/galeri')->with('success', 'Foto berhasil dihapus.');
    }
}
