@extends('layouts.app')

@section('title', 'Antar pesanan')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Pesanan untuk diantar 🚲</h1>
            <p>Mulai pengantaran saat pesanan siap, lalu konfirmasi setelah sampai.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            @forelse ($orders as $order)
                <article class="card delivery-card">
                    <div>
                        <strong>{{ $order->code }}</strong>
                        <p class="mb-0">{{ $order->user->name }} · {{ $order->address }}</p>
                        <p class="small muted">{{ $order->scheduled_date->format('d M Y') }} pukul {{ $order->scheduled_time }} · {{ $order->items_count }} item · {{ $order->total_label }}</p>
                        @if ($order->notes)<p class="small"><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
                    </div>
                    <div class="delivery-card__actions">
                        <span class="badge badge--pink">{{ $order->status_label }}</span>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn--sm btn--ghost">Detail</a>
                        <form method="POST" action="{{ route('driver.orders.status', $order) }}">
                            @csrf
                            @method('PATCH')
                            @if ($order->status === 'ready')
                                <input type="hidden" name="status" value="out_for_delivery">
                                <button class="btn btn--sm" type="submit">Mulai antar</button>
                            @else
                                <input type="hidden" name="status" value="delivered">
                                <button class="btn btn--sm" type="submit">Konfirmasi terkirim</button>
                            @endif
                        </form>
                    </div>
                </article>
            @empty
                <div class="card empty-state">
                    <span class="empty-state__icon" aria-hidden="true">🌸</span>
                    <h2>Belum ada pengantaran</h2>
                    <p class="muted">Pesanan antar yang ditugaskan kepadamu akan muncul di sini.</p>
                </div>
            @endforelse

            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
