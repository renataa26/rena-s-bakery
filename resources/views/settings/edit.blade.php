@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <header class="page-head">
        <div class="container">
            <h1>Pengaturan ⚙️</h1>
            <p>Keamanan akun dan preferensi notifikasi.</p>
        </div>
    </header>

    <section class="section">
        <div class="container profile-layout">
            <aside class="card">
                <div class="avatar-show" aria-hidden="true">{{ $user->avatar }}</div>
                <h3 class="text-center">{{ $user->name }}</h3>
                <p class="text-center muted small">{{ $user->email }}</p>

                <nav class="side-nav">
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <a href="{{ route('settings.edit') }}" class="is-active">Pengaturan</a>
                    <a href="{{ route('orders.index') }}">Pesanan saya</a>
                </nav>
            </aside>

            <div>
                <div class="card">
                    <h3>🔐 Ganti password</h3>
                    <form method="POST" action="{{ route('settings.password') }}">
                        @csrf
                        @method('PATCH')

                        <div class="field">
                            <label class="label" for="current_password">Password saat ini</label>
                            <input id="current_password" type="password" name="current_password" class="input" autocomplete="current-password">
                            @error('current_password')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="grid-2">
                            <div class="field">
                                <label class="label" for="password">Password baru</label>
                                <input id="password" type="password" name="password" class="input" autocomplete="new-password">
                                @error('password')<span class="error-text">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="label" for="password_confirmation">Ulangi password baru</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn--sm">Ganti password</button>
                    </form>
                </div>

                <div class="card mt-3">
                    <h3>📬 Preferensi</h3>
                    <form method="POST" action="{{ route('settings.preferences') }}">
                        @csrf
                        @method('PATCH')
                        <label class="check">
                            <input type="checkbox" name="promo_opt_in" value="1" @checked($user->promo_opt_in)>
                            <span>Kirimi saya info promo &amp; menu baru lewat email.</span>
                        </label>
                        <button type="submit" class="btn btn--sm btn--ghost mt-2">Simpan preferensi</button>
                    </form>
                </div>

                <div class="card mt-3" style="border-color: var(--red)">
                    <h3>💔 Hapus akun</h3>
                    <p class="small muted">Tindakan ini permanen. Semua pesanan dan data akunmu akan dihapus.</p>

                    <form method="POST" action="{{ route('settings.account.destroy') }}"
                          onsubmit="return confirm('Yakin mau hapus akun? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')

                        <div class="field">
                            <label class="label" for="delete_password">Ketik password untuk konfirmasi</label>
                            <input id="delete_password" type="password" name="password" class="input" required>
                            @error('password')<span class="error-text">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn btn--sm btn--danger">Hapus akun saya</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
