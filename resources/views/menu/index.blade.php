@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Menu 🍞</h1>
            <p>Roti, kue, kue kering, dan minuman — semuanya dibuat segar.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="menu-toolbar">
                <div class="chip-row" aria-label="Filter kategori">
                    <a href="{{ route('menu.index') }}"
                       class="chip {{ request('category') ? '' : 'chip--active' }}">Semua</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('menu.index', ['category' => $category] + request()->only('q')) }}"
                           class="chip {{ request('category') === $category ? 'chip--active' : '' }}">{{ $category }}</a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('menu.index') }}" class="search-form" role="search">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="search" name="q" value="{{ request('q') }}" class="input"
                           placeholder="Cari roti, kue..." aria-label="Cari produk">
                    <button type="submit" class="btn btn--sm">Cari</button>
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="empty-state card">
                    <span class="empty-state__icon">🍽️</span>
                    <h3>Tidak ada hasil</h3>
                    <p class="muted">Coba kata kunci lain atau lihat semua menu.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn--sm">Lihat semua</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
