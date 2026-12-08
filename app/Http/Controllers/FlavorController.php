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
        return view('admin.flavors.form', [
            'flavor' => new ProductFlavor,
            'products' => Product::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'name' => 'required|string|min:2|max:50',
        ], [
            'product_id.required' => 'Pilih produknya dulu.',
            'product_id.integer' => 'Produk yang dipilih tidak valid.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'name.required' => 'Nama rasa wajib diisi.',
            'name.string' => 'Nama rasa harus berupa teks.',
            'name.min' => 'Nama rasa minimal 2 karakter.',
            'name.max' => 'Nama rasa maksimal 50 karakter.',
        ]);

        // Cek apakah rasa ini sudah ada di produk yang sama
        $sudahAda = ProductFlavor::where('product_id', $data['product_id'])
            ->where('name', $data['name'])
            ->exists();

        if ($sudahAda) {
            return back()->withErrors(['name' => 'Rasa ini sudah ada di produk tersebut.'])->withInput();
        }

        ProductFlavor::create($data);

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil ditambahkan.');
    }

    public function edit(ProductFlavor $flavor)
    {
        return view('admin.flavors.form', [
            'flavor' => $flavor,
            'products' => Product::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ProductFlavor $flavor)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'name' => 'required|string|min:2|max:50',
        ], [
            'product_id.required' => 'Pilih produknya dulu.',
            'product_id.integer' => 'Produk yang dipilih tidak valid.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'name.required' => 'Nama rasa wajib diisi.',
            'name.string' => 'Nama rasa harus berupa teks.',
            'name.min' => 'Nama rasa minimal 2 karakter.',
            'name.max' => 'Nama rasa maksimal 50 karakter.',
        ]);

        // Cek apakah rasa ini sudah ada di produk yang sama (selain rasa yang sedang diedit)
        $sudahAda = ProductFlavor::where('product_id', $data['product_id'])
            ->where('name', $data['name'])
            ->where('id', '!=', $flavor->id)
            ->exists();

        if ($sudahAda) {
            return back()->withErrors(['name' => 'Rasa ini sudah ada di produk tersebut.'])->withInput();
        }

        $flavor->update($data);

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil diubah.');
    }

    public function destroy(ProductFlavor $flavor)
    {
        $flavor->delete();

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil dihapus.');
    }
}
