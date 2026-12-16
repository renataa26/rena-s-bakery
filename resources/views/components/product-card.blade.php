@props(['product'])

<article class="product-card">
    <a href="{{ route('menu.show', $product) }}" class="product-card__art" aria-label="Lihat {{ $product->name }}">
        <span aria-hidden="true">{{ $product->pixel_art }}</span>
    </a>

    <div class="product-card__body">
        <div>
            <h3 class="product-card__name">
                <a href="{{ route('menu.show', $product) }}" style="border:0">{{ $product->name }}</a>
            </h3>
            @if ($product->badge)
                <span class="badge badge--pink">{{ $product->badge }}</span>
            @endif
        </div>

        <p class="product-card__desc">{{ \Illuminate\Support\Str::limit($product->description, 62) }}</p>

        <div class="product-card__footer">
            <span class="product-card__price">{{ $product->price_label }}</span>

            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn btn--sm" aria-label="Tambah {{ $product->name }} ke keranjang">＋</button>
            </form>
        </div>
    </div>
</article>
