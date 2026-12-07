{{-- Navbar global. Milik Nopal. --}}
<header class="navbar">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}" class="navbar__brand">🍲 Kitchen List</a>

        <form action="{{ route('recipes.index') }}" method="GET" class="navbar__search" role="search">
            <label for="nav-q" class="sr-only">Cari resep</label>
            <input id="nav-q" type="search" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari resep atau bahan…">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>

        <nav class="navbar__links" aria-label="Menu utama">
            <a href="{{ route('recipes.index') }}" class="btn btn-text">Resep</a>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-text">Admin</a>
                @endif
                <a href="{{ route('orders.index') }}" class="btn btn-text">Pesanan</a>
                <a href="{{ route('cart.index') }}" class="btn btn-text navbar__cart">
                    Keranjang
                    <span class="badge" x-data x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak></span>
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-text">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</a>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-text">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
