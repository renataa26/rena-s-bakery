@extends('layouts.app')

@section('title', 'Admin · Peran akun')

@section('content')
    <div class="admin-bar">
        <div class="container admin-bar__inner">
            <strong>PANEL ADMIN</strong>
            <span>
                <a href="{{ route('admin.orders.index') }}">Pesanan</a> ·
                <a href="{{ route('admin.products.index') }}">Produk</a> ·
                <a href="{{ route('admin.users.index') }}">Peran akun</a>
            </span>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <h1>Kelola peran akun</h1>
            <p class="muted">Atur akun pelanggan, admin toko, dan driver. Pendaftaran baru selalu menjadi pelanggan.</p>

            <div class="role-list">
                @foreach ($users as $user)
                    <article class="card role-card">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <p class="small muted mb-0">{{ $user->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="role-form">
                            @csrf
                            @method('PATCH')
                            <label class="sr-only" for="role-{{ $user->id }}">Peran {{ $user->name }}</label>
                            <select id="role-{{ $user->id }}" name="role" class="select" @disabled($user->is(auth()->user()))>
                                <option value="customer" @selected($user->hasRole('customer'))>Pelanggan</option>
                                <option value="admin" @selected($user->hasRole('admin'))>Admin</option>
                                <option value="driver" @selected($user->hasRole('driver'))>Driver</option>
                            </select>
                            @if (! $user->is(auth()->user()))
                                <button type="submit" class="btn btn--sm">Simpan</button>
                            @else
                                <span class="small muted">Akun admin aktif</span>
                            @endif
                        </form>
                    </article>
                @endforeach
            </div>

            <div class="mt-3">{{ $users->links() }}</div>
        </div>
    </section>
@endsection
