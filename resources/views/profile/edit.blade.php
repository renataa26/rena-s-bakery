@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <header class="page-head">
        <div class="container text-center">
            <h1>Profil 🐰</h1>
            <p>{{ $user->name }} · {{ $user->email }}</p>
        </div>
    </header>

    <section class="section">
        <div class="container profile-edit-wrap">
            <div class="card profile-edit-card">
                <div class="avatar-show" aria-hidden="true">{{ $user->avatar }}</div>
                <div class="stat-row">
                    <div class="stat">
                        <strong>{{ $stats['orders'] }}</strong>
                        <span>Pesanan</span>
                    </div>
                    <div class="stat">
                        <strong style="font-size: 10px">Rp {{ number_format($stats['spent'], 0, ',', '.') }}</strong>
                        <span>Total belanja</span>
                    </div>
                </div>

                <h2 class="text-center">Ubah profil</h2>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <span class="label">Avatar</span>
                        <div class="avatar-picker">
                            @foreach ($avatars as $avatar)
                                <label>
                                    <input type="radio" name="avatar" value="{{ $avatar }}"
                                           @checked(old('avatar', $user->avatar) === $avatar)>
                                    <span aria-hidden="true">{{ $avatar }}</span>
                                    <span class="sr-only">Pilih avatar {{ $avatar }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('avatar')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="name">Nama</label>
                            <input id="name" type="text" name="name" class="input" value="{{ old('name', $user->name) }}">
                            @error('name')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field">
                            <label class="label" for="email">Email</label>
                            <input id="email" type="email" name="email" class="input" value="{{ old('email', $user->email) }}">
                            @error('email')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="label" for="phone">Telepon</label>
                            <input id="phone" type="text" name="phone" class="input" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx">
                            @error('phone')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="field">
                            <label class="label" for="address">Alamat</label>
                            <input id="address" type="text" name="address" class="input" value="{{ old('address', $user->address) }}" placeholder="Jalan, kota">
                            @error('address')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <button type="submit" class="btn">Simpan profil</button>
                </form>
            </div>
        </div>
    </section>
@endsection
