<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductFlavor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $data = $this->validateFlavor($request);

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
        $data = $this->validateFlavor($request, $flavor);

        $flavor->update($data);

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil diubah.');
    }

    public function destroy(ProductFlavor $flavor)
    {
        $flavor->delete();

        return redirect('/admin/rasa')->with('success', 'Rasa berhasil dihapus.');
    }

    private function validateFlavor(Request $request, ?ProductFlavor $flavor = null): array
    {
        return $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('product_flavors')
                    ->where('product_id', $request->input('product_id'))
                    ->ignore($flavor),
            ],
        ], [
            'product_id.required' => 'Pilih produknya dulu.',
            'product_id.integer' => 'Produk yang dipilih tidak valid.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'name.required' => 'Nama rasa wajib diisi.',
            'name.string' => 'Nama rasa harus berupa teks.',
            'name.min' => 'Nama rasa minimal 2 karakter.',
            'name.max' => 'Nama rasa maksimal 50 karakter.',
            'name.unique' => 'Rasa ini sudah ada di produk tersebut.',
        ]);
    }
}
