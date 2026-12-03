<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductFlavor;
use Illuminate\Http\Request;

class FlavorController extends Controller
{
    public function index()
    {
        $flavors = ProductFlavor::with('product')
            ->orderBy('product_id')
            ->get();

        return view('admin.flavors.index', [
            'flavors' => $flavors,
        ]);
    }

    public function create()
    {
        $products = Product::orderBy('sort_order')->get();

        return view('admin.flavors.create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:50',
        ], [
            'product_id.required' => 'Pilih produknya dulu.',
            'name.required' => 'Nama rasa wajib diisi.',
            'name.max' => 'Nama rasa maksimal 50 karakter.',
        ]);

        ProductFlavor::create($data);

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil ditambahkan.');
    }

    public function edit(ProductFlavor $flavor)
    {
        $products = Product::orderBy('sort_order')->get();

        return view('admin.flavors.edit', [
            'flavor' => $flavor,
            'products' => $products,
        ]);
    }

    public function update(Request $request, ProductFlavor $flavor)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:50',
        ], [
            'product_id.required' => 'Pilih produknya dulu.',
            'name.required' => 'Nama rasa wajib diisi.',
            'name.max' => 'Nama rasa maksimal 50 karakter.',
        ]);

        $flavor->update($data);

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil diubah.');
    }

    public function destroy(ProductFlavor $flavor)
    {
        $flavor->delete();

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil dihapus.');
    }
}
