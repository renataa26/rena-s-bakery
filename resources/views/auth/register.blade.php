@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="container auth-wrap">
        <div class="auth-card">
            <h1>Daftar akun 🌸</h1>
            <p class="muted small">Buat akun untuk memesan dan memantau pesananmu.</p>

            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label class="label" for="name">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           class="input @error('name') input--error @enderror"
                           autocomplete="name" required autofocus placeholder="Nama kamu">
                    @error('name')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="input @error('email') input--error @enderror"
                           autocomplete="email" required placeholder="kamu@email.com">
                    @error('email')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="label" for="password">Password</label>
                        <input id="password" type="password" name="password"
                               class="input @error('password') input--error @enderror"
                               autocomplete="new-password" required placeholder="min. 8 karakter">
                        @error('password')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label class="label" for="password_confirmation">Ulangi password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               class="input" autocomplete="new-password" required placeholder="ulangi password">
                    </div>
                </div>

                <div class="field">
                    <label class="check">
                        <input type="checkbox" name="terms" value="1" @checked(old('terms'))>
                        <span>Saya setuju dengan syarat &amp; ketentuan Rena’s Bakery.</span>
                    </label>
                    @error('terms')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn--block">Daftar →</button>
            </form>

            <p class="auth-switch">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>

        <div class="auth-aside" aria-hidden="true">
            <div class="auth-aside__art">🍓</div>
            <h2>Gabung komunitas</h2>
            <p>Dapat info menu baru, promo musiman, dan promo kelopak sakura.</p>
        </div>
    </div>
@endsection
