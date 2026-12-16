@extends('layouts.app')

@section('title', 'Admin · Pesanan')

@section('content')
    <div class="admin-bar">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px">
            <span>⚙️ PANEL ADMIN · PESANAN</span>
            <span>
                <a href="{{ route('admin.orders.index') }}">Pesanan</a> ·
                <a href="{{ route('admin.products.index') }}">Produk</a> ·
                <a href="{{ route('admin.users.index') }}">Peran akun</a> ·
                <a href="{{ route('home') }}">← Toko</a>
            </span>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <h1>Semua pesanan</h1>

            <div class="admin-grid">
                <div class="admin-stat">
                    <strong>{{ $summary['total'] }}</strong>
                    <span>Total pesanan</span>
                </div>
                <div class="admin-stat">
                    <strong>{{ $summary['pending'] }}</strong>
                    <span>Menunggu konfirmasi</span>
                </div>
                <div class="admin-stat">
                    <strong style="font-size: 11px">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</strong>
                    <span>Total pendapatan</span>
                </div>
            </div>

            @forelse ($orders as $order)
                <div class="card" style="margin-bottom: 14px">
                    <div class="order-card__top">
                        <div>
                            <span class="order-card__code">{{ $order->code }}</span>
                            <div class="order-meta mt-2">
                                <span>👤 {{ $order->user->name }}</span>
                                <span>🗓️ {{ $order->scheduled_date->format('d M Y') }} · {{ $order->scheduled_time }}</span>
                                <span>{{ $order->fulfillment === 'delivery' ? '🚲 Antar' : '🏪 Ambil' }}</span>
                                <span>📦 {{ $order->items_count }} item</span>
                            </div>
                        </div>
                        <div style="text-align: right">
                            <strong class="pixel-font" style="font-size: 11px">{{ $order->total_label }}</strong>
                            <div class="mt-2"><span class="badge badge--pink">{{ $order->status_label }}</span></div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 10px">
                        <a href="{{ route('orders.show', $order) }}" class="small">Lihat detail →</a>

                        @if (array_key_exists($order->status, \App\Models\Order::ADMIN_STATUSES))
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="status-{{ $order->id }}">Status</label>
                                <select id="status-{{ $order->id }}" name="status" class="select">
                                    @foreach (\App\Models\Order::ADMIN_STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn--sm">Simpan status</button>
                            </form>
                        @endif
                    </div>

                    @if ($order->fulfillment === 'delivery')
                        <form method="POST" action="{{ route('admin.orders.driver', $order) }}" class="driver-assign">
                            @csrf
                            @method('PATCH')
                            <label for="driver-{{ $order->id }}">Driver: {{ $order->driver?->name ?? 'Belum ditugaskan' }}</label>
                            <select id="driver-{{ $order->id }}" name="driver_id" class="select" required>
                                <option value="">Pilih driver</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}" @selected($order->driver_id === $driver->id)>{{ $driver->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn--sm btn--ghost" @disabled($drivers->isEmpty())>Tugaskan</button>
                        </form>
                    @endif
                </div>
            @empty
                <p>Belum ada pesanan.</p>
            @endforelse

            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
