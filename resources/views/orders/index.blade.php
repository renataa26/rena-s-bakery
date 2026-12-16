@extends('layouts.app')

@section('title', 'Pesanan saya')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Pesanan saya 📦</h1>
            <p>Semua pesanan yang pernah kamu buat.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="order-card">
                    <div class="order-card__top">
                        <span class="order-card__code">{{ $order->code }}</span>
                        <span @class([
                            'badge',
                            'badge--green' => in_array($order->status, ['ready', 'delivered', 'completed']),
                            'badge--pink' => in_array($order->status, ['pending', 'confirmed', 'baking', 'out_for_delivery']),
                            'badge--red' => $order->status === 'cancelled',
                        ])>{{ $order->status_label }}</span>
                    </div>

                    <div class="order-meta">
                        <span>🗓️ {{ $order->scheduled_date->format('d M Y') }} · {{ $order->scheduled_time }}</span>
                        <span>{{ $order->fulfillment === 'delivery' ? '🚲 Antar' : '🏪 Ambil di toko' }}</span>
                        <span>💰 {{ $order->total_label }}</span>
                    </div>
                </a>
            @empty
                <div class="empty-state card">
                    <span class="empty-state__icon">📦</span>
                    <h3>Belum ada pesanan</h3>
                    <p class="muted">Pesanan pertamamu menunggu!</p>
                    <a href="{{ route('menu.index') }}" class="btn">Pesan sekarang</a>
                </div>
            @endforelse

            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
