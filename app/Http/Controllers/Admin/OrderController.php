<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'driver'])->withCount('items')->latest()->paginate(10);
        $drivers = User::where('role', 'driver')->orderBy('name')->get(['id', 'name']);

        $summary = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => Order::whereNotIn('status', ['cancelled'])->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'summary', 'drivers'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::ADMIN_STATUSES))],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('status', 'Status pesanan '.$order->code.' jadi "'.$order->status_label.'".');
    }

    public function assignDriver(Request $request, Order $order)
    {
        abort_unless($order->fulfillment === 'delivery', 422, 'Driver hanya dapat ditugaskan pada pesanan antar.');
        abort_unless(in_array($order->status, ['pending', 'confirmed', 'baking', 'ready'], true), 422, 'Pesanan ini sudah tidak dapat ditugaskan ke driver.');

        $data = $request->validate([
            'driver_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'driver')],
        ]);

        $order->update(['driver_id' => $data['driver_id'] ?? null]);

        return back()->with('status', $data['driver_id']
            ? 'Driver berhasil ditugaskan untuk pesanan '.$order->code.'.'
            : 'Driver pesanan '.$order->code.' berhasil dilepas.');
    }
}
