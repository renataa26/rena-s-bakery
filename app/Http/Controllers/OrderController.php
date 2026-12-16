<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /** Ongkir datar, gratis di atas ambang tertentu. */
    public const DELIVERY_FEE = 10000;

    public const FREE_DELIVERY_MIN = 150000;

    public function create()
    {
        $items = Cart::items();

        if (empty($items)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong. Pilih menu dulu ya 🍞']);
        }

        $products = Product::whereIn('id', array_keys($items))->get();
        $lines = $products->map(fn ($p) => (object) [
            'product' => $p,
            'qty' => $items[$p->id],
            'line_total' => $p->price * $items[$p->id],
        ]);
        $subtotal = $lines->sum('line_total');

        return view('orders.create', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'deliveryFee' => self::DELIVERY_FEE,
            'freeDeliveryMin' => self::FREE_DELIVERY_MIN,
        ]);
    }

    public function store(Request $request)
    {
        $items = Cart::items();

        if (empty($items)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $data = $request->validate([
            'fulfillment' => ['required', 'in:pickup,delivery'],
            'address' => ['required_if:fulfillment,delivery', 'nullable', 'string', 'max:200'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'payment_method' => ['required', 'in:cash,transfer'],
            'notes' => ['nullable', 'string', 'max:300'],
        ], [], [
            'fulfillment' => 'metode pengambilan',
            'address' => 'alamat',
            'scheduled_date' => 'tanggal',
            'scheduled_time' => 'jam',
            'payment_method' => 'metode bayar',
            'notes' => 'catatan',
        ]);

        $products = Product::available()->whereIn('id', array_keys($items))->get();

        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Semua produk di keranjang tidak tersedia.']);
        }

        $subtotal = $products->sum(fn ($p) => $p->price * $items[$p->id]);
        $deliveryFee = $data['fulfillment'] === 'delivery' && $subtotal < self::FREE_DELIVERY_MIN
            ? self::DELIVERY_FEE
            : 0;

        $order = DB::transaction(function () use ($data, $items, $products, $subtotal, $deliveryFee, $request) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'code' => $this->generateCode(),
                'status' => 'pending',
                'fulfillment' => $data['fulfillment'],
                'address' => $data['fulfillment'] === 'delivery' ? $data['address'] : null,
                'notes' => $data['notes'] ?? null,
                'scheduled_date' => $data['scheduled_date'],
                'scheduled_time' => $data['scheduled_time'],
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
            ]);

            foreach ($products as $product) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'pixel_art' => $product->pixel_art,
                    'price' => $product->price,
                    'qty' => $items[$product->id],
                ]);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('orders.show', $order)
            ->with('status', 'Pesanan '.$order->code.' berhasil dibuat! 🎉');
    }

    public function index()
    {
        $orders = request()->user()->orders()->latest()->paginate(6);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = auth()->user();
        abort_unless(
            $order->user_id === $user?->id || $user?->hasRole('admin') || $order->driver_id === $user?->id,
            403
        );

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    private function generateCode(): string
    {
        do {
            $code = 'SB-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
