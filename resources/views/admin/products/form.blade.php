@extends('layouts.app')

@section('title', 'Admin · ' . ($product->exists ? 'Edit produk' : 'Produk baru'))

@section('content')
    <section class="section">
        <div class="container" style="max-width: 720px">
            <nav class="breadcrumb">
                <a href="{{ route('admin.products.index') }}">Admin produk</a> ›
                {{ $product->exists ? 'Edit' : 'Baru' }}
            </nav>

            <div class="card">
                <h1>{{ $product->exists ? 'Edit produk' : 'Produk baru' }}</h1>

                <form method="POST"
                      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
                    @csrf
                    @if ($product->exists)
                        @method('PUT')
                    @endif

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="name">Nama</label>
                            <input id="name" type="text" name="name" class="input" value="{{ old('name', $product->name) }}">
                            @error('name')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field">
                            <label class="label" for="category">Kategori</label>
                            <input id="category" type="text" name="category" class="input" list="categories"
                                   value="{{ old('category', $product->category) }}" placeholder="Roti / Kue / Minuman">
                            <datalist id="categories">
                                <option value="Roti"><option value="Kue"><option value="Kue Kering"><option value="Minuman">
                            </datalist>
                            @error('category')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="textarea">{{ old('description', $product->description) }}</textarea>
                        @error('description')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="price">Harga (Rp)</label>
                            <input id="price" type="number" name="price" class="input" min="1000" step="500"
                                   value="{{ old('price', $product->price) }}">
                            @error('price')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field">
                            <label class="label" for="pixel_art">Ikon (emoji)</label>
                            <input id="pixel_art" type="text" name="pixel_art" class="input"
                                   value="{{ old('pixel_art', $product->pixel_art ?? '🍰') }}" placeholder="🍰">
                            @error('pixel_art')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="badge">Badge (opsional)</label>
                            <input id="badge" type="text" name="badge" class="input"
                                   value="{{ old('badge', $product->badge) }}" placeholder="Best Seller / Baru">
                            @error('badge')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field" style="align-self: end">
                            <label class="check">
                                <input type="checkbox" name="is_available" value="1"
                                       @checked(old('is_available', $product->is_available ?? true))>
                                <span>Tersedia untuk dipesan</span>
                            </label>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap">
                        <button type="submit" class="btn">{{ $product->exists ? 'Simpan perubahan' : 'Tambah produk' }}</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
