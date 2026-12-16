@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <section class="section">
        <div class="container">
            <nav class="breadcrumb" aria-label="Remah roti">
                <a href="{{ route('menu.index') }}">Menu</a> ›
                <a href="{{ route('menu.index', ['category' => $product->category]) }}">{{ $product->category }}</a> ›
                {{ $product->name }}
            </nav>

            <div class="product-detail">
                <div class="product-detail__art" aria-hidden="true">{{ $product->pixel_art }}</div>

                <div>
                    @if ($product->badge)
                        <span class="badge badge--pink">{{ $product->badge }}</span>
                    @endif
                    <h1>{{ $product->name }}</h1>
                    <p class="muted">{{ $product->category }}</p>
                    <p>{{ $product->description }}</p>

                    <p class="mt-2"><span class="price-tag">{{ $product->price_label }}</span></p>

                    @if ($product->is_available)
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-3">
                            @csrf
                            <div class="grid-2" style="align-items: end; max-width: 420px">
                                <div class="field mb-0">
                                    <span class="label" id="qty-label">Jumlah</span>
                                    <div class="qty" data-qty>
                                        <button type="button" data-step="-1" aria-label="Kurangi jumlah">−</button>
                                        <input type="number" name="qty" value="1" min="1" max="20" aria-labelledby="qty-label">
                                        <button type="button" data-step="1" aria-label="Tambah jumlah">+</button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn--block">Tambah ke keranjang 🧺</button>
                            </div>
                        </form>
                    @else
                        <p class="alert alert--error mt-3">Produk ini sedang habis. Cek menu lain dulu ya 🙏</p>
                    @endif
                </div>
            </div>

            @if ($others->isNotEmpty())
                <hr class="mt-3">
                <h2>Mungkin kamu suka</h2>
                <div class="product-grid">
                    @foreach ($others as $other)
                        <x-product-card :product="$other" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/app-interactions.js')
    @endpush
@endsection
