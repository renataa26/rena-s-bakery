@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="container auth-wrap">
        <div class="auth-card">
            <h1>Masuk 🌸</h1>
            <p class="muted small">Halo lagi! Lanjut pesan roti favoritmu.</p>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="input @error('email') input--error @enderror"
                           autocomplete="email" required autofocus placeholder="kamu@email.com">
                    @error('email')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Password</label>
                    <input id="password" type="password" name="password"
                           class="input @error('password') input--error @enderror"
                           autocomplete="current-password" required placeholder="••••••••">
                    @error('password')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label class="check">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="btn btn--block">Masuk →</button>
            </form>

            <p class="auth-switch">
                Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
            </p>
        </div>

        <div class="auth-aside" aria-hidden="true">
            <div class="auth-aside__art">🧁</div>
            <h2>Selamat datang kembali</h2>
            <p>Setiap pesananmu tercatat rapi — cek status panggangnya kapan saja.</p>
        </div>
    </div>
@endsection
