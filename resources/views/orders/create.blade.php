@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Checkout 🛒</h1>
            <p>Satu langkah lagi sebelum rotinya dipanggang.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <form method="POST" action="{{ route('orders.store') }}"
                  class="cart-layout" data-checkout
                  data-subtotal="{{ $subtotal }}" data-fee="{{ $deliveryFee }}" data-free-min="{{ $freeDeliveryMin }}">
                @csrf

                <div class="card">
                    <h3>Detail pesanan</h3>

                    <div class="field">
                        <span class="label">Metode pengambilan</span>
                        <label class="radio-card">
                            <input type="radio" name="fulfillment" value="pickup" @checked(old('fulfillment', 'pickup') === 'pickup')>
                            🏪 Ambil di toko (gratis)
                        </label>
                        <label class="radio-card">
                            <input type="radio" name="fulfillment" value="delivery" @checked(old('fulfillment') === 'delivery')>
                            🚲 Antar ke alamat (Rp {{ number_format($deliveryFee, 0, ',', '.') }}, gratis di atas Rp {{ number_format($freeDeliveryMin, 0, ',', '.') }})
                        </label>
                        @error('fulfillment')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field" data-address-box hidden>
                        <label class="label" for="address">Alamat pengantaran</label>
                        <textarea id="address" name="address" class="textarea" data-address-input
                                  placeholder="Jalan, nomor rumah, kelurahan, kota">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="scheduled_date">Tanggal</label>
                            <input id="scheduled_date" type="date" name="scheduled_date" class="input"
                                   min="{{ now()->toDateString() }}" value="{{ old('scheduled_date', now()->toDateString()) }}">
                            @error('scheduled_date')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field">
                            <label class="label" for="scheduled_time">Jam</label>
                            <input id="scheduled_time" type="time" name="scheduled_time" class="input"
                                   min="08:00" max="21:00" value="{{ old('scheduled_time', '10:00') }}">
                            @error('scheduled_time')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="field">
                        <span class="label">Metode bayar</span>
                        <label class="radio-card">
                            <input type="radio" name="payment_method" value="cash" @checked(old('payment_method', 'cash') === 'cash')>
                            💵 Bayar di toko
                        </label>
                        <label class="radio-card">
                            <input type="radio" name="payment_method" value="transfer" @checked(old('payment_method') === 'transfer')>
                            🏦 Transfer bank
                        </label>
                        @error('payment_method')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field mb-0">
                        <label class="label" for="notes">Catatan (opsional)</label>
                        <textarea id="notes" name="notes" class="textarea"
                                  placeholder="Contoh: tanpa kacang, tulisan 'Selamat ulang tahun'">{{ old('notes') }}</textarea>
                        @error('notes')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                </div>

                <aside class="card">
                    <h3>Pesananmu</h3>

                    <ul class="summary-list">
                        @foreach ($lines as $line)
                            <li>
                                <span>{{ $line->product->pixel_art }} {{ $line->product->name }} × {{ $line->qty }}</span>
                                <span>Rp {{ number_format($line->line_total, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <ul class="summary-list">
                        <li><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                        <li><span>Ongkir</span><span data-fee-line>Rp 0</span></li>
                        <li class="total"><span>Total</span><span data-total-line>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                    </ul>

                    <button type="submit" class="btn btn--block">Buat pesanan 🎉</button>
                    <a href="{{ route('cart.index') }}" class="btn btn--sm btn--ghost btn--block mt-2">← Ubah keranjang</a>
                </aside>
            </form>
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/app-interactions.js')
    @endpush
@endsection
