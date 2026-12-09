<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a
        class="bottom-nav__item {{ request()->routeIs('home') ? 'is-active' : '' }}"
        href="{{ route('home') }}"
        @if (request()->routeIs('home')) aria-current="page" @endif
    >
        <span class="bottom-nav__icon"><svg class="icon" aria-hidden="true"><use href="#i-home"/></svg></span>
        <span>Beranda</span>
    </a>
    <a
        class="bottom-nav__item {{ request()->routeIs('recipes.*') ? 'is-active' : '' }}"
        href="{{ route('recipes.index') }}"
        @if (request()->routeIs('recipes.*')) aria-current="page" @endif
    >
        <span class="bottom-nav__icon"><svg class="icon" aria-hidden="true"><use href="#i-book"/></svg></span>
        <span>Resep</span>
    </a>
    <a
        class="bottom-nav__item {{ request()->routeIs('cart.*', 'checkout.*') ? 'is-active' : '' }}"
        href="{{ auth()->check() ? route('cart.index') : route('login') }}"
        @if (request()->routeIs('cart.*', 'checkout.*')) aria-current="page" @endif
    >
        <span class="bottom-nav__icon">
            <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>
            @auth
                <span class="bottom-nav__badge" x-data x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak></span>
            @endauth
        </span>
        <span>Keranjang</span>
    </a>
    <a
        class="bottom-nav__item {{ request()->routeIs('profile.*', 'orders.*', 'login', 'register', 'admin.*') ? 'is-active' : '' }}"
        href="{{ auth()->check() ? route('profile.edit') : route('login') }}"
        @if (request()->routeIs('profile.*', 'orders.*', 'login', 'register', 'admin.*')) aria-current="page" @endif
    >
        <span class="bottom-nav__icon"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg></span>
        <span>{{ auth()->check() ? 'Akun' : 'Masuk' }}</span>
    </a>
</nav>
