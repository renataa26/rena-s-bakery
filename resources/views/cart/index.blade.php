@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Keranjang 🧺</h1>
            <p>Periksa pesananmu sebelum checkout.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            @if ($products->isEmpty())
                <div class="empty-state card">
                    <span class="empty-state__icon">🧺</span>
                    <h3>Keranjang masih kosong</h3>
                    <p class="muted">Yuk pilih roti atau kue dulu.</p>
                    <a href="{{ route('menu.index') }}" class="btn">Lihat menu</a>
                </div>
            @else
                <div class="cart-layout">
                    <div class="card">
                        @foreach ($products as $line)
                            <div class="cart-row">
                                <div class="cart-row__art" aria-hidden="true">{{ $line->product->pixel_art }}</div>

                                <div>
                                    <p class="cart-row__name">
                                        <a href="{{ route('menu.show', $line->product) }}" style="border:0">{{ $line->product->name }}</a>
                                    </p>
                                    <p class="small muted mb-0">{{ $line->product->price_label }} / item</p>
                                </div>

                                <form method="POST" action="{{ route('cart.update', $line->product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="qty" data-qty data-auto-submit>
                                        <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                                        <input type="number" name="qty" value="{{ $line->qty }}" min="0" max="20" aria-label="Jumlah {{ $line->product->name }}">
                                        <button type="button" data-step="1" aria-label="Tambah">+</button>
                                    </div>
                                    <noscript><button type="submit" class="btn btn--sm mt-2">Ubah</button></noscript>
                                </form>

                                <div class="cart-row__actions" style="text-align: right">
                                    <p class="pixel-font small mb-0">Rp {{ number_format($line->line_total, 0, ',', '.') }}</p>
                                    <form method="POST" action="{{ route('cart.remove', $line->product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--sm btn--danger mt-2">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <aside class="card">
                        <h3>Ringkasan</h3>
                        <ul class="summary-list">
                            <li><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                            <li><span>Ongkir (antar)</span><span>Rp 10.000</span></li>
                            <li><span>Gratis ongkir mulai</span><span>Rp 150.000</span></li>
                            <li class="total"><span>Total sementara</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                        </ul>

                        @auth
                            <a href="{{ route('orders.create') }}" class="btn btn--block">Lanjut checkout →</a>
                        @else
                            <p class="small">Masuk dulu untuk melanjutkan pemesanan.</p>
                            <a href="{{ route('login') }}" class="btn btn--block">Masuk / daftar →</a>
                        @endauth

                        <a href="{{ route('menu.index') }}" class="btn btn--sm btn--ghost btn--block mt-2">Tambah menu lagi</a>
                    </aside>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/app-interactions.js')
    @endpush
@endsection
