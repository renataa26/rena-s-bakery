@extends('layouts.app')

@section('title', 'Pesanan '.$order->code)

@php
    $steps = [
        ['icon' => '📝', 'label' => 'Menunggu'],
        ['icon' => '✅', 'label' => 'Dikonfirmasi'],
        ['icon' => '🔥', 'label' => 'Dipanggang'],
        ['icon' => '🎁', 'label' => 'Siap'],
    ];
    if ($order->fulfillment === 'delivery') {
        $steps[] = ['icon' => '🚲', 'label' => 'Diantar'];
        $steps[] = ['icon' => '🌸', 'label' => 'Terkirim'];
    } else {
        $steps[] = ['icon' => '🌸', 'label' => 'Selesai'];
    }
@endphp

@section('content')
    <section class="section">
        <div class="container">
            <nav class="breadcrumb"><a href="{{ auth()->user()->hasRole('driver') ? route('driver.orders.index') : route('orders.index') }}">{{ auth()->user()->hasRole('driver') ? 'Pengantaran' : 'Pesanan saya' }}</a> › {{ $order->code }}</nav>

            <div class="cart-layout">
                <div>
                    <div class="card">
                        <div class="order-card__top">
                            <h1 class="mb-0" style="font-size: clamp(13px, 2vw, 18px)">{{ $order->code }}</h1>
                            <span @class([
                                'badge',
                                'badge--green' => in_array($order->status, ['ready', 'delivered', 'completed']),
                                'badge--pink' => in_array($order->status, ['pending', 'confirmed', 'baking', 'out_for_delivery']),
                                'badge--red' => $order->status === 'cancelled',
                            ])>{{ $order->status_label }}</span>
                        </div>

                        @if ($order->status === 'cancelled')
                            <p class="alert alert--error mt-2">Pesanan ini dibatalkan. Hubungi toko kalau ada pertanyaan.</p>
                        @else
                            <div class="quest" role="list" aria-label="Progres pesanan">
                                @foreach ($steps as $i => $step)
                                    <div role="listitem" @class([
                                        'quest__step',
                                        'is-done' => $i < $order->progress_step,
                                        'is-current' => $i === $order->progress_step,
                                    ])>
                                        <div class="quest__node" aria-hidden="true">{{ $step['icon'] }}</div>
                                        <div class="quest__label">{{ $step['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($order->driver)
                                <p class="small muted">Driver pengantar: {{ $order->driver->name }}</p>
                            @endif
                            <p class="small muted text-center">Pantau pembaruan pesanan di sini. Simpan kode pesanan ini ya!</p>
                        @endif
                    </div>

                    <div class="card mt-3">
                        <h3>Item</h3>
                        @foreach ($order->items as $item)
                            <div class="cart-row" style="grid-template-columns: 52px 1fr auto">
                                <div class="cart-row__art" aria-hidden="true">{{ $item->pixel_art }}</div>
                                <div>
                                    <p class="cart-row__name">{{ $item->product_name }}</p>
                                    <p class="small muted mb-0">{{ $item->qty }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <strong class="small">Rp {{ number_format($item->line_total, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach

                        <ul class="summary-list mt-2">
                            <li><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></li>
                            <li><span>Ongkir</span><span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span></li>
                            <li class="total"><span>Total</span><span>{{ $order->total_label }}</span></li>
                        </ul>
                    </div>
                </div>

                <aside class="card">
                    <h3>Detail</h3>
                    <ul class="detail-list">
                        <li><span class="k">Tanggal</span><span class="v">{{ $order->scheduled_date->format('d M Y') }}</span></li>
                        <li><span class="k">Jam</span><span class="v">{{ $order->scheduled_time }}</span></li>
                        <li><span class="k">Pengambilan</span><span class="v">{{ $order->fulfillment_label }}</span></li>
                        <li><span class="k">Pembayaran</span><span class="v">{{ $order->payment_label }}</span></li>
                        @if ($order->address)
                            <li><span class="k">Alamat</span><span class="v">{{ $order->address }}</span></li>
                        @endif
                        @if ($order->notes)
                            <li><span class="k">Catatan</span><span class="v">{{ $order->notes }}</span></li>
                        @endif
                        <li><span class="k">Dibuat</span><span class="v">{{ $order->created_at->format('d M Y H:i') }}</span></li>
                    </ul>

                    <a href="{{ route('menu.index') }}" class="btn btn--block mt-2">Pesan lagi</a>
                    <a href="{{ route('orders.index') }}" class="btn btn--sm btn--ghost btn--block mt-2">← Semua pesanan</a>
                </aside>
            </div>
        </div>
    </section>
@endsection
