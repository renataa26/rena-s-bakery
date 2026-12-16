<header class="navbar">
    <div class="container navbar__inner">
        <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav-links" aria-label="Buka menu navigasi">
            <span></span><span></span><span></span>
        </button>

        <a href="{{ route('home') }}" class="brand">
            <span class="brand__icon" aria-hidden="true">🌸</span>
            Rena’s Bakery
        </a>

        <ul class="nav-links" id="nav-links" data-nav-links>
            <li><a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Beranda</a></li>
            <li><a href="{{ route('menu.index') }}" @class(['is-active' => request()->routeIs('menu.*')])>Menu</a></li>
            <li><a href="{{ route('locations.index') }}" @class(['is-active' => request()->routeIs('locations.*')])>Lokasi</a></li>
            @auth
                @if (auth()->user()->hasRole('customer'))
                    <li><a href="{{ route('orders.index') }}" @class(['is-active' => request()->routeIs('orders.index')])>Pesanan</a></li>
                @endif
                <li><a href="{{ route('settings.edit') }}" @class(['is-active' => request()->routeIs('settings.*')])>Pengaturan</a></li>
                @if (auth()->user()->hasRole('driver'))
                    <li><a href="{{ route('driver.orders.index') }}" @class(['is-active' => request()->routeIs('driver.*')])>Antar pesanan</a></li>
                @endif
                @if (auth()->user()->hasRole('admin'))
                    <li><a href="{{ route('admin.orders.index') }}" @class(['is-active' => request()->routeIs('admin.orders.*')])>Pesanan toko</a></li>
                    <li><a href="{{ route('admin.users.index') }}" @class(['is-active' => request()->routeIs('admin.users.*')])>Kelola peran</a></li>
                @endif
            @endauth
        </ul>

        <div class="nav-actions">
            @if (! auth()->check() || auth()->user()->hasRole('customer'))
                <a href="{{ route('cart.index') }}" class="cart-link">
                    🧺 Keranjang
                    <span class="cart-count">{{ \App\Support\Cart::count() }}</span>
                </a>
            @endif

            @auth
                <a href="{{ route('profile.edit') }}" class="profile-link" aria-label="Profil {{ auth()->user()->name }}">
                    <span class="profile-link__avatar" aria-hidden="true">{{ auth()->user()->avatar }}</span>
                    <span>Profil</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--sm btn--ghost">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn--sm btn--ghost" data-auth-open="login">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn--sm" data-auth-open="register">Daftar</a>
            @endauth
        </div>
    </div>
</header>
