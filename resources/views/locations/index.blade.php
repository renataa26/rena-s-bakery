@extends('layouts.app')

@section('title', 'Lokasi')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Lokasi 📍</h1>
            <p>Temukan cabang Rena’s Bakery terdekat.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            @if ($locations->isEmpty())
                <p>Belum ada lokasi terdaftar.</p>
            @else
                <div class="location-grid">
                    @foreach ($locations as $location)
                        <article class="card" style="padding: 0; overflow: hidden">
                            <div class="map-pixel" role="img" aria-label="Ilustrasi peta lokasi {{ $location->name }}"></div>

                            <div style="padding: 18px">
                                <div style="display: flex; justify-content: space-between; gap: 8px; align-items: start">
                                    <h3 style="margin-bottom: 10px">{{ str_replace('Sakura Bakery', 'Rena’s Bakery', $location->name) }}</h3>
                                    @if ($location->is_main)
                                        <span class="badge badge--green">Utama</span>
                                    @endif
                                </div>

                                <ul class="detail-list">
                                    <li><span class="k">Alamat</span><span class="v">{{ $location->address }}</span></li>
                                    <li><span class="k">Telepon</span><span class="v">{{ $location->phone }}</span></li>
                                    <li><span class="k">Jam buka</span><span class="v">{{ $location->hours_label }}</span></li>
                                </ul>

                                @if ($location->maps_url)
                                    <a href="{{ $location->maps_url }}" target="_blank" rel="noopener"
                                       class="btn btn--sm btn--ghost btn--block mt-2">Buka di Google Maps ↗</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
