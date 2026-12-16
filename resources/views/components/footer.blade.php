<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div>
                <h4>🌸 Rena’s Bakery</h4>
                <p>Roti dan kue hangat dengan nuansa sakura. Dibuat setiap pagi, dikirim dengan cinta.</p>
                <p class="small">Buka setiap hari · 08.00 – 21.00</p>
            </div>

            <div>
                <h4>Jelajahi</h4>
                <ul>
                    <li><a href="{{ route('menu.index') }}">Menu</a></li>
                    <li><a href="{{ route('locations.index') }}">Lokasi toko</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
                    @auth
                        <li><a href="{{ route('orders.index') }}">Pesanan saya</a></li>
                    @else
                        <li><a href="{{ route('register') }}">Daftar akun</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h4>Hubungi</h4>
                <ul>
                    <li>📞 021-555-0123</li>
                    <li>✉️ halo@sakurabakery.test</li>
                    <li>📍 Jl. Bunga Sakura No. 12, Jakarta Selatan</li>
                </ul>
            </div>
        </div>

        <div class="footer__bottom">
            <span>© {{ date('Y') }} Rena’s Bakery · dibuat dengan 🍰 &amp; 🌸</span>
            <span>Laravel · Blade · Pixel CSS</span>
        </div>
    </div>
</footer>
