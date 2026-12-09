<footer class="footer">
    <div class="container">
        <div class="footer__inner">
            <div>
                <a href="{{ route('home') }}" class="footer__brand">
                    <svg class="icon" aria-hidden="true"><use href="#i-chef-hat"/></svg>
                    <span>Kitchen List</span>
                </a>
                <p class="footer__desc">Masak jadi lebih mudah: pilih resep rumahan, centang bahan yang sudah ada, lalu belanja sisanya sekaligus.</p>
            </div>

            <nav class="footer__links" aria-label="Tautan footer">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('recipes.index') }}">Katalog Resep</a>
                @auth
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                    <a href="{{ route('orders.index') }}">Pesanan</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>

        <div class="footer__meta">
            <p>© {{ date('Y') }} Kitchen List</p>
            <p>Foto masakan &amp; bahan bersumber dari Wikimedia Commons dan TheMealDB.</p>
        </div>
    </div>
</footer>
