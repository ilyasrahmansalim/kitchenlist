@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <section class="home-hero">
        <div class="home-hero__copy">
            <span class="home-hero__eyebrow">Inspirasi masak setiap hari</span>
            <h1>Mau masak apa hari ini?</h1>
            <p>Temukan resep mudah, cek bahan yang sudah ada di dapur, lalu lanjut masak dengan tenang.</p>

            <form action="{{ route('recipes.index') }}" method="GET" class="home-search" role="search">
                <label for="home-q" class="sr-only">Cari resep atau bahan</label>
                <span class="home-search__icon" aria-hidden="true">⌕</span>
                <input
                    id="home-q"
                    name="q"
                    type="search"
                    class="search-input"
                    value="{{ request('q') }}"
                    placeholder="Cari resep atau bahan..."
                >
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        <div class="home-hero__visual" aria-label="Inspirasi masakan rumahan">
            @if ($featuredRecipes->isNotEmpty())
                <img
                    src="{{ $featuredRecipes->first()->image_url }}"
                    alt="{{ $featuredRecipes->first()->title }}"
                    width="680"
                    height="520"
                >
            @else
                <img
                    src="{{ asset('images/placeholder.svg') }}"
                    alt="Masakan rumahan"
                    width="680"
                    height="520"
                >
            @endif
            <div class="home-hero__note">
                <strong>Masak yang kamu suka</strong>
                <span>Lebih sederhana, lebih terasa</span>
            </div>
        </div>
    </section>

    <section class="home-section" id="categories">
        <div class="home-section__heading">
            <div>
                <span class="home-section__kicker">Pilih berdasarkan suasana hati</span>
                <h2 class="section-title">Kategori Populer</h2>
            </div>
            <a href="{{ route('recipes.index') }}" class="home-section__link">Kategori lainnya</a>
        </div>

        @if ($categories->isNotEmpty())
            <div class="category-grid">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('recipes.index', ['category' => $category['value']]) }}"
                        class="category-tile home-category"
                    >
                        <span class="home-category__emoji" aria-hidden="true">{{ $category['emoji'] }}</span>
                        <span>{{ $category['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="home-category-empty">
                <p>Belum ada kategori resep. Resep baru akan muncul di sini saat tersedia.</p>
                <a href="{{ route('recipes.index') }}" class="btn btn-outline btn-sm">Jelajahi resep</a>
            </div>
        @endif
    </section>

    <section class="home-section">
        <div class="home-section__heading">
            <div>
                <span class="home-section__kicker">Pilihan untukmu</span>
                <h2 class="section-title">Resep Unggulan</h2>
            </div>
            <a href="{{ route('recipes.index') }}" class="home-section__link">Lihat semua resep</a>
        </div>

        @if ($featuredRecipes->isNotEmpty())
            <div class="featured-grid">
                @foreach ($featuredRecipes as $recipe)
                    <article class="featured-card">
                        <a href="{{ route('recipes.show', $recipe) }}" class="featured-card__link">
                            <img
                                class="featured-card__image"
                                src="{{ $recipe->image_url }}"
                                alt="{{ $recipe->title }}"
                                width="480"
                                height="360"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="featured-card__body">
                                <span class="badge">{{ $recipe->category ?: 'Resep pilihan' }}</span>
                                <h3>{{ $recipe->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($recipe->description, 92) }}</p>
                                <div class="featured-card__meta">
                                    <span aria-label="Waktu memasak">◷ {{ $recipe->cook_time_minutes ?: '-' }} menit</span>
                                    <span aria-label="Jumlah porsi">♙ {{ $recipe->servings ?: '-' }} porsi</span>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="home-empty">
                <span aria-hidden="true">🍲</span>
                <h3>Resep unggulan sedang disiapkan</h3>
                <p>Kembali lagi sebentar ya. Inspirasi masak baru akan segera hadir.</p>
            </div>
        @endif
    </section>

    <section class="home-section">
        <div class="home-section__heading">
            <div>
                <span class="home-section__kicker">Pilihan lain untuk dicoba</span>
                <h2 class="section-title">Resep Lainnya</h2>
            </div>
            <a href="{{ route('recipes.index') }}" class="home-section__link">Semua resep</a>
        </div>

        @if ($moreRecipes->isNotEmpty())
            <div class="grid-recipes">
                @foreach ($moreRecipes as $recipe)
                    <article>
                        <a href="{{ route('recipes.show', $recipe) }}" class="recipe-card card">
                            <img
                                class="recipe-card__media"
                                src="{{ $recipe->image_url }}"
                                alt="{{ $recipe->title }}"
                                width="360"
                                height="270"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="recipe-card__body">
                                <h3 class="recipe-card__title">{{ $recipe->title }}</h3>
                                <p class="recipe-card__meta">
                                    ◷ {{ $recipe->cook_time_minutes ?: '-' }} menit
                                    · {{ $recipe->category ?: 'Resep rumahan' }}
                                </p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="home-empty">
                <span aria-hidden="true">🥣</span>
                <h3>Koleksi resep masih bertambah</h3>
                <p>Resep lainnya akan muncul di sini saat tersedia.</p>
                <a href="{{ route('recipes.index') }}" class="btn btn-outline">Lihat katalog resep</a>
            </div>
        @endif
    </section>

    <section class="home-about" id="about">
        <div>
            <span class="home-section__kicker">Tentang Kitchen List</span>
            <h2 class="section-title">Inspirasi masak yang terasa lebih mudah</h2>
        </div>
        <div class="home-about__copy">
            <p>
                Temukan resep rumahan, tandai bahan yang sudah tersedia, lalu ikuti tutorial
                memasak langkah demi langkah. Kamu bisa fokus menyiapkan hidangan dengan nyaman.
            </p>
            <a href="{{ route('recipes.index') }}" class="btn btn-outline">Jelajahi resep</a>
        </div>
    </section>
@endsection
