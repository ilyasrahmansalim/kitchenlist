{{-- Navbar global sesuai desain referensi Kitchen List. --}}
<header class="navbar" x-data="{ mobileMenu: false }" @keydown.escape.window="mobileMenu = false">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}" class="navbar__brand">
            <span class="navbar__brand-mark" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24"><use href="#i-chef-hat"/></svg>
            </span>
            <span>Kitchen List</span>
        </a>

        <nav class="navbar__nav" aria-label="Menu utama">
            <a
                href="{{ route('home') }}"
                class="navbar__nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                @if (request()->routeIs('home')) aria-current="page" @endif
            >Beranda</a>
            <a
                href="{{ route('recipes.index') }}"
                class="navbar__nav-link {{ request()->routeIs('recipes.*') ? 'is-active' : '' }}"
                @if (request()->routeIs('recipes.*')) aria-current="page" @endif
            >Resep</a>
            @auth
                <a
                    href="{{ route('orders.index') }}"
                    class="navbar__nav-link {{ request()->routeIs('orders.*') ? 'is-active' : '' }}"
                    @if (request()->routeIs('orders.*')) aria-current="page" @endif
                >Pesanan</a>
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="navbar__nav-link {{ request()->routeIs('admin.*') ? 'is-active' : '' }}"
                        @if (request()->routeIs('admin.*')) aria-current="page" @endif
                    >Admin</a>
                @endif
            @endauth
        </nav>

        <div class="navbar__tools">
            <form action="{{ route('recipes.index') }}" method="GET" class="navbar__search" role="search">
                <label for="nav-q" class="sr-only">Cari resep atau bahan</label>
                <svg class="icon icon--sm navbar__search-icon" aria-hidden="true"><use href="#i-search"/></svg>
                <input
                    id="nav-q"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    class="search-input"
                    placeholder="Cari resep atau bahan..."
                >
            </form>

            @auth
                <a
                    href="{{ route('cart.index') }}"
                    class="navbar__icon-btn"
                    aria-label="Keranjang belanja"
                >
                    <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>
                    <span
                        class="navbar__badge"
                        x-data
                        x-show="$store.cart.count > 0"
                        x-text="$store.cart.count"
                        x-cloak
                    ></span>
                </a>
                <a
                    href="{{ route('profile.edit') }}"
                    class="navbar__icon-btn"
                    aria-label="Profil {{ auth()->user()->name }}"
                >
                    <svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm navbar__cta">Keluar</button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="navbar__icon-btn"
                    aria-label="Masuk ke akun"
                >
                    <svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm navbar__cta">Daftar</a>
            @endauth

            <button
                type="button"
                class="navbar__menu-btn"
                :aria-expanded="mobileMenu.toString()"
                aria-controls="mobile-nav-drawer"
                @click="mobileMenu = !mobileMenu"
            >
                <svg class="icon icon--sm" aria-hidden="true"><use x-bind:href="mobileMenu ? '#i-close' : '#i-menu'"/></svg>
                <span>Menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-nav-drawer" class="navbar__drawer" x-show="mobileMenu" x-cloak>
        <form action="{{ route('recipes.index') }}" method="GET" class="navbar__drawer-search" role="search">
            <label for="mobile-nav-q" class="sr-only">Cari resep atau bahan</label>
            <input
                id="mobile-nav-q"
                type="search"
                name="q"
                value="{{ request('q') }}"
                class="search-input"
                placeholder="Cari resep atau bahan..."
            >
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>

        <nav class="navbar__drawer-links" aria-label="Menu mobile">
            <a href="{{ route('home') }}" class="btn btn-text">Beranda</a>
            <a href="{{ route('recipes.index') }}" class="btn btn-text">Katalog Resep</a>
            @auth
                <a href="{{ route('cart.index') }}" class="btn btn-text">
                    Keranjang
                    <span class="badge" x-data x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak></span>
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-text">Riwayat Pesanan</a>
                <a href="{{ route('profile.edit') }}" class="btn btn-text">Profil ({{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }})</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-text">Dashboard Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
            @endauth
        </nav>
    </div>
</header>
