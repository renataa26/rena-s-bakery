<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->withCount('items')
            ->where('driver_id', auth()->id())
            ->where('fulfillment', 'delivery')
            ->whereIn('status', ['ready', 'out_for_delivery'])
            ->orderBy('scheduled_date')->orderBy('scheduled_time')->paginate(12);

        return view('driver.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->driver_id === auth()->id() && $order->fulfillment === 'delivery', 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['out_for_delivery', 'delivered'])],
        ]);

        $allowed = match ($order->status) {
            'ready' => ['out_for_delivery'],
            'out_for_delivery' => ['delivered'],
            default => [],
        };

        abort_unless(in_array($data['status'], $allowed, true), 422, 'Status pesanan ini tidak dapat diubah ke tahap tersebut.');

        $order->update(['status' => $data['status']]);

        return back()->with('status', 'Status pesanan '.$order->code.' diperbarui menjadi '.$order->status_label.'.');
    }
}
