<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::items();
        $products = Product::whereIn('id', array_keys($items))->get()
            ->map(fn ($p) => (object) [
                'product' => $p,
                'qty' => $items[$p->id],
                'line_total' => $p->price * $items[$p->id],
            ]);

        $subtotal = $products->sum('line_total');

        return view('cart.index', compact('products', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_available, 404);

        Cart::add($product->id, (int) $request->input('qty', 1));

        if ($request->boolean('checkout')) {
            return redirect()->route('cart.index')->with('status', $product->name.' ditambahkan ke keranjang 🛒');
        }

        return back()->with('status', $product->name.' masuk keranjang! 🧺');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        Cart::update($product->id, (int) $data['qty']);

        return redirect()->route('cart.index')->with('status', 'Keranjang diperbarui.');
    }

    public function remove(Product $product)
    {
        Cart::remove($product->id);

        return redirect()->route('cart.index')->with('status', $product->name.' dihapus dari keranjang.');
    }
}
