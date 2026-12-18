<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fff8f7">
    <title>@yield('title', 'Rena’s Bakery') · Rena’s Bakery</title>
    <meta name="description" content="@yield('meta_description', 'Rena’s Bakery - roti dan kue segar dengan sentuhan sakura. Pesan online untuk diambil di toko atau diantar.')">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌸</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="sr-only" href="#main">Lompat ke konten utama</a>

    <div class="topbar">
        🌸 Gratis ongkir untuk pesanan <span>di atas Rp 150.000</span> · Buka setiap hari pukul 08.00–21.00
    </div>

    @include('components.navbar')
    @include('components.auth-dialog')

    <main id="main">
        @if (session('status'))
            <div class="container mt-3">
                <div class="alert alert--success" role="status">🍰 <span>{{ session('status') }}</span></div>
            </div>
        @endif

        @if ($errors->any())
            <div class="container mt-3">
                <div class="alert alert--error" role="alert">
                    ⚠️
                    <div>
                        <strong>Ada yang perlu diperbaiki:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>
