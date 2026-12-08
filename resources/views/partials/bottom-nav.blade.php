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
        <span class="bottom-nav__icon"><svg class="icon" aria-hidden="true"><use href="#i-search"/></svg></span>
        <span>Cari</span>
    </a>
    <a
        class="bottom-nav__item {{ request()->routeIs('profile.*', 'login', 'register', 'admin.*') ? 'is-active' : '' }}"
        href="{{ auth()->check() ? route('profile.edit') : route('login') }}"
        @if (request()->routeIs('profile.*', 'login', 'register', 'admin.*')) aria-current="page" @endif
    >
        <span class="bottom-nav__icon"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg></span>
        <span>Akun</span>
    </a>
</nav>
