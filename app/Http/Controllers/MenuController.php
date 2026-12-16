<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        $products = Product::available()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('menu.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $others = Product::available()
            ->where('category', $product->category)
            ->whereKeyNot($product->id)
            ->limit(3)
            ->get();

        return view('menu.show', compact('product', 'others'));
    }
}
