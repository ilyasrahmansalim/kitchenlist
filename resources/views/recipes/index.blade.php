@extends('layouts.app')

@section('title', 'Katalog Resep')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <section class="recipe-catalog">
        <header class="recipe-catalog__intro">
            <span class="home-section__kicker">Cari inspirasi dari dapur</span>
            <h1 class="section-title">Katalog Resep</h1>
            <p>Temukan masakan yang cocok dari nama resep, bahan, atau kategori.</p>
        </header>

        <form action="{{ route('recipes.index') }}" method="GET" class="recipe-catalog__filters" role="search">
            <div class="form-group recipe-catalog__search">
                <label for="recipe-search" class="label">Cari resep atau bahan</label>
                <input
                    id="recipe-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    class="search-input"
                    placeholder="Contoh: ayam, soto, atau bawang"
                >
            </div>

            <div class="form-group recipe-catalog__category">
                <label for="recipe-category" class="label">Kategori</label>
                <select id="recipe-category" name="category" class="input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $availableCategory)
                        <option value="{{ $availableCategory }}" @selected($category === $availableCategory)>
                            {{ $availableCategory }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="recipe-catalog__actions">
                <button type="submit" class="btn btn-primary">Cari resep</button>
                @if ($search !== '' || $category !== '')
                    <a href="{{ route('recipes.index') }}" class="btn btn-text">Hapus filter</a>
                @endif
            </div>
        </form>

        <div class="recipe-catalog__results">
            @if ($recipes->isNotEmpty())
                <div class="recipe-catalog__summary" aria-live="polite">
                    <h2 class="section-title">
                        @if ($search !== '' || $category !== '')
                            Hasil resep
                        @else
                            Semua resep
                        @endif
                    </h2>
                    <p>{{ $recipes->total() }} resep ditemukan</p>
                </div>

                <div class="grid-recipes">
                    @foreach ($recipes as $recipe)
                        <article class="card recipe-catalog__card">
                            <a href="{{ route('recipes.show', $recipe) }}" class="recipe-card">
                                <div class="recipe-card__media-wrap">
                                    <img
                                        class="recipe-card__media"
                                        src="{{ $recipe->image_url }}"
                                        alt="{{ $recipe->title }}"
                                        width="360"
                                        height="270"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                                <div class="recipe-card__body">
                                    <span class="badge">{{ $recipe->category ?: 'Resep rumahan' }}</span>
                                    <h3 class="recipe-card__title">{{ $recipe->title }}</h3>
                                    @if ($recipe->description)
                                        <p class="recipe-catalog__description">
                                            {{ \Illuminate\Support\Str::limit($recipe->description, 88) }}
                                        </p>
                                    @endif
                                    <p class="recipe-card__meta">
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-clock"/></svg>
                                        <span>{{ $recipe->cook_time_minutes ?: '-' }} menit</span>
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-users"/></svg>
                                        <span>{{ $recipe->servings ?: '-' }} porsi</span>
                                    </p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

                {{ $recipes->links() }}
            @else
                <div class="home-empty">
                    <span class="home-empty__icon" aria-hidden="true">
                        <svg class="icon icon--lg"><use href="#i-book"/></svg>
                    </span>
                    @if ($search !== '' || $category !== '')
                        <h2>Belum ada resep yang cocok</h2>
                        <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                        <a href="{{ route('recipes.index') }}" class="btn btn-outline">Lihat semua resep</a>
                    @else
                        <h2>Resep sedang disiapkan</h2>
                        <p>Belum ada resep yang tersedia. Coba kembali lagi nanti ya.</p>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
