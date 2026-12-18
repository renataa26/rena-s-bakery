<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('category')->orderBy('name')->paginate(12);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        Product::create($this->validated($request));

        return redirect()->route('admin.products.index')->with('status', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.index')->with('status', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Produk dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:400'],
            'price' => ['required', 'integer', 'min:1000', 'max:2000000'],
            'pixel_art' => ['required', 'string', 'max:8'],
            'badge' => ['nullable', 'string', 'max:30'],
            'is_available' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'price' => 'harga',
            'pixel_art' => 'ikon produk',
        ]);

        $data['slug'] = Str::slug($data['name']).($product ? '-'.$product->id : '-'.Str::lower(Str::random(4)));
        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
