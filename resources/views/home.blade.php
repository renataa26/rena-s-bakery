@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Adegan toko pixel hanya tampil pada kotak ilustrasi di beranda --}}
    <section class="hero">
        <div class="container hero__inner">
            <div>
                <h1 class="hero__title">
                    Roti hangat<br>
                    dengan <span class="accent">sentuhan sakura</span> 🌸
                </h1>
                <p class="hero__text">
                    Selamat datang di Rena’s Bakery! Roti &amp; kue dibuat setiap pagi,
                    dipesan online, siap diambil atau diantar ke rumahmu.
                </p>
                <div class="hero__cta">
                    <a href="{{ route('menu.index') }}" class="btn">Lihat menu</a>
                    <a href="{{ auth()->check() ? route('menu.index') : route('register') }}" class="btn btn--ghost">
                        {{ auth()->check() ? 'Pesan sekarang' : 'Daftar dulu' }}
                    </a>
                </div>
            </div>

            <div class="hero__art" aria-label="Ilustrasi pixel toko Rena’s Bakery dengan bunga sakura" role="img">
                <canvas id="sakura-canvas" aria-hidden="true"></canvas>
                <span class="scene__petal scene__petal--one">✿</span>
                <span class="scene__petal scene__petal--two">✿</span>
                <div class="shop">
                    <div class="shop__roof"></div>
                    <div class="shop__body">
                        <div class="shop__sign">RENA’S BAKERY</div>
                        <div class="shop__window"><span>🍰</span><span>🥐</span></div>
                        <div class="shop__door"><span class="shop__open">OPEN</span><span>🚪</span></div>
                    </div>
                    <div class="shop__ground"></div>
                </div>
                <span class="scene__caption">fresh from our oven · made with love</span>
            </div>
        </div>
    </section>

    {{-- Favorit --}}
    <section class="section">
        <div class="container">
            <div class="section__head">
                <div>
                    <h2>Favorit pelanggan 🌸</h2>
                    <p>Yang paling sering dipesan minggu ini.</p>
                </div>
                <a href="{{ route('menu.index') }}" class="btn btn--sm btn--ghost">Semua menu →</a>
            </div>

            <div class="product-grid">
                @forelse ($featured as $product)
                    <x-product-card :product="$product" />
                @empty
                    <p>Belum ada produk. Jalankan seeder dulu ya.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Kenapa kami --}}
    <section class="section section--alt">
        <div class="container">
            <div class="section__head">
                <div>
                    <h2>Kenapa Rena’s Bakery?</h2>
                    <p>Sedikit hal kecil yang kami jaga.</p>
                </div>
            </div>

            <div class="feature-grid">
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">🥖</div>
                    <h3>Dipanggang harian</h3>
                    <p>Adonan dibuat pagi-pagi, tidak ada roti kemarin di rak kami.</p>
                </div>
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">🚲</div>
                    <h3>Antar atau ambil</h3>
                    <p>Pilih diantar ke rumah atau ambil langsung di toko tanpa antre.</p>
                </div>
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">💌</div>
                    <h3>Pesan dengan mudah</h3>
                    <p>Pilih roti favorit, tentukan cara pengambilan, lalu pantau pesananmu.</p>
                </div>
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">🌸</div>
                    <h3>Bahan pilihan</h3>
                    <p>Mentega, susu, dan coklat asli. Tanpa pengawet tambahan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Lokasi & jam buka --}}
    <section class="section">
        <div class="container">
            <div class="info-strip">
                <div class="info-card">
                    <h3>📍 Kunjungi toko</h3>
                    @if ($mainLocation)
                        <p><strong>{{ str_replace('Sakura Bakery', 'Rena’s Bakery', $mainLocation->name) }}</strong><br>{{ $mainLocation->address }}</p>
                        <p class="small">Telepon: {{ $mainLocation->phone }} · Jam buka: {{ $mainLocation->hours_label }}</p>
                    @else
                        <p>Lokasi belum diatur.</p>
                    @endif
                    <a href="{{ route('locations.index') }}" class="btn btn--sm btn--ghost mt-2">Lihat semua lokasi</a>
                </div>

                <div class="info-card">
                    <h3>⏰ Status hari ini</h3>
                    @php
                        $now = now();
                        $open = $mainLocation ? $mainLocation->open_time : '08:00';
                        $close = $mainLocation ? $mainLocation->close_time : '21:00';
                        $isOpen = $now->format('H:i') >= $open && $now->format('H:i') < $close;
                    @endphp
                    <p>
                        <span class="status-dot {{ $isOpen ? 'status-dot--open' : 'status-dot--closed' }}"></span>
                        {{ $isOpen ? 'Sedang buka' : 'Sedang tutup' }}
                        · {{ $open }} – {{ $close }}
                    </p>
                    <p class="small">Sekarang: {{ $now->format('H:i') }} WIB, {{ $now->translatedFormat('l, j F Y') }}</p>
                    <p class="small">Pesanan online tetap bisa dibuat kapan saja untuk tanggal pengambilan berikutnya.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/sakura.js')
@endpush
