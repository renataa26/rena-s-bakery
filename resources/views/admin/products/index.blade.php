@extends('layouts.app')

@section('title', 'Admin · Produk')

@section('content')
    <div class="admin-bar">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px">
            <span>⚙️ PANEL ADMIN · PRODUK</span>
            <span>
                <a href="{{ route('admin.orders.index') }}">Pesanan</a> ·
                <a href="{{ route('admin.products.index') }}">Produk</a> ·
                <a href="{{ route('home') }}">← Toko</a>
            </span>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="section__head">
                <div>
                    <h1>Kelola produk</h1>
                    <p>{{ $products->total() }} produk terdaftar.</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn">+ Produk baru</a>
            </div>

            <div class="card table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <strong>{{ $product->pixel_art }} {{ $product->name }}</strong>
                                    @if ($product->badge)
                                        <br><span class="badge badge--pink">{{ $product->badge }}</span>
                                    @endif
                                </td>
                                <td>{{ $product->category }}</td>
                                <td>{{ $product->price_label }}</td>
                                <td>
                                    @if ($product->is_available)
                                        <span class="badge badge--green">Tersedia</span>
                                    @else
                                        <span class="badge badge--red">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn--sm btn--ghost">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                              onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn--sm btn--danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $products->links() }}</div>
        </div>
    </section>
@endsection
