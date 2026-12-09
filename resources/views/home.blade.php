@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ @filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <div class="home-layout" x-data="homeRecipes()">
        {{-- Kolom utama kiri --}}
        <div class="home-main">
            {{-- 1. Hero Banner Terakota --}}
            <section class="home-hero-banner" aria-labelledby="hero-heading">
                <svg class="home-hero-banner__batik" viewBox="0 0 180 180" fill="none" aria-hidden="true">
                    <circle cx="40" cy="140" r="76" stroke="currentColor" stroke-width="1.5" stroke-dasharray="5 5"/>
                    <circle cx="40" cy="140" r="52" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M10 170c25-30 55-40 85-35M5 130c30-15 60-5 75 20M50 175c15-35 45-55 80-55" stroke="currentColor" stroke-width="1.4"/>
                </svg>

                <svg class="home-hero-banner__leaves" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                    <path d="M125 145C110 95 75 55 25 25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M98 102c-22-12-40-8-52 8 22 10 42 6 52-8Z" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M76 74c-20-16-38-14-52 0 18 14 38 12 52 0Z" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M108 112c16-20 20-38 10-54-16 14-20 34-10 54Z" stroke="currentColor" stroke-width="1.5"/>
                </svg>

                <div class="home-hero-banner__copy">
                    <h1 id="hero-heading">Masak masakan rumahan tanpa repot belanja</h1>
                    <p>Pilih resep favoritmu, centang bahan yang sudah ada di dapur, lalu belanja sisanya sekali jalan.</p>

                    <form action="{{ route('recipes.index') }}" method="GET" class="home-hero-search" role="search">
                        <label for="home-q" class="sr-only">Cari resep atau bahan</label>
                        <svg class="icon home-hero-search__icon" aria-hidden="true"><use href="#i-search"/></svg>
                        <input
                            id="home-q"
                            name="q"
                            type="search"
                            class="home-hero-search__input"
                            value="{{ request('q') }}"
                            placeholder="Cari soto, rendang, atau bahan..."
                        >
                        <button type="submit" class="home-hero-search__btn" aria-label="Cari resep">
                            <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                        </button>
                    </form>
                </div>

                @if ($heroRecipe)
                    <a href="{{ route('recipes.show', $heroRecipe) }}" class="home-hero-banner__dish" aria-label="Lihat resep {{ $heroRecipe->title }}">
                        <span class="home-hero-banner__coaster" aria-hidden="true"></span>
                        <img
                            src="{{ $heroRecipe->image_url }}"
                            alt="{{ $heroRecipe->title }}"
                            width="420"
                            height="420"
                            fetchpriority="high"
                        >
                    </a>
                @endif
            </section>

            {{-- 2. Bar Kategori dengan Navigasi Panah --}}
            <section class="home-categories" aria-labelledby="categories-heading">
                <h2 id="categories-heading" class="sr-only">Kategori Resep</h2>

                @if ($categories->isNotEmpty())
                    <div class="home-categories__bar">
                        <button
                            type="button"
                            class="home-categories__arrow"
                            aria-label="Geser kategori ke kiri"
                            @click="scrollCategories(-1)"
                        >
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-chevron-left"/></svg>
                        </button>

                        <div class="home-categories__track" x-ref="catTrack">
                            @foreach ($categories as $category)
                                <a
                                    href="{{ route('recipes.index', ['category' => $category['value']]) }}"
                                    class="category-tile home-category-tile"
                                >
                                    <span class="home-category-tile__icon" aria-hidden="true">
                                        <svg class="icon icon--lg"><use href="#{{ $category['icon'] }}"/></svg>
                                    </span>
                                    <span class="home-category-tile__label">{{ $category['label'] }}</span>
                                </a>
                            @endforeach
                        </div>

                        <button
                            type="button"
                            class="home-categories__arrow"
                            aria-label="Geser kategori ke kanan"
                            @click="scrollCategories(1)"
                        >
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-chevron-right"/></svg>
                        </button>
                    </div>
                @else
                    <div class="home-category-empty">
                        <p>Belum ada kategori resep. Kategori akan tampil saat resep tersedia.</p>
                        <a href="{{ route('recipes.index') }}" class="btn btn-outline btn-sm">Jelajahi resep</a>
                    </div>
                @endif
            </section>

            {{-- 3. Resep Populer (4 kartu sejajar) --}}
            <section class="home-section" aria-labelledby="popular-heading">
                <div class="home-section__heading">
                    <div class="home-section__title-wrap">
                        <span class="home-section__crown" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><use href="#i-crown"/></svg>
                        </span>
                        <h2 id="popular-heading" class="section-title">Resep Populer</h2>
                    </div>
                    <a href="{{ route('recipes.index') }}" class="home-section__link">Lihat semua</a>
                </div>

                @if ($featuredRecipes->isNotEmpty())
                    <div class="home-popular-grid">
                        @foreach ($featuredRecipes as $recipe)
                            <article class="card recipe-card home-popular-card">
                                <div class="recipe-card__media-wrap">
                                    <a href="{{ route('recipes.show', $recipe) }}" class="home-popular-card__img-link">
                                        <img
                                            class="recipe-card__media"
                                            src="{{ $recipe->image_url }}"
                                            alt="{{ $recipe->title }}"
                                            width="360"
                                            height="270"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </a>
                                    <button
                                        type="button"
                                        class="home-fav-btn"
                                        :class="{ 'is-saved': isSaved('{{ $recipe->slug }}') }"
                                        :aria-pressed="isSaved('{{ $recipe->slug }}').toString()"
                                        aria-label="Simpan {{ $recipe->title }} ke daftar favorit"
                                        @click="toggleSave('{{ $recipe->slug }}')"
                                    >
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-heart"/></svg>
                                    </button>
                                </div>
                                <a href="{{ route('recipes.show', $recipe) }}" class="recipe-card__body home-popular-card__body">
                                    <h3 class="recipe-card__title">{{ $recipe->title }}</h3>
                                    <p class="recipe-card__meta">
                                        <span>{{ $recipe->cook_time_minutes ?: '-' }} menit</span>
                                        <span>{{ $recipe->servings ?: '-' }} porsi</span>
                                    </p>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="home-empty">
                        <h3>Resep populer sedang disiapkan</h3>
                        <p>Kembali lagi sebentar ya. Inspirasi masak baru akan segera hadir.</p>
                    </div>
                @endif
            </section>
        </div>

        {{-- Kolom samping kanan (Sage Featured + Notepad Checklist) --}}
        <aside class="home-aside" aria-label="Sorotan dan panduan belanja">
            @if ($highlightRecipe)
                <section class="home-aside-featured" aria-labelledby="highlight-heading">
                    <svg class="home-aside-featured__wave" viewBox="0 0 320 180" fill="currentColor" aria-hidden="true">
                        <path d="M0 95c68-50 135 28 210-12 45-24 80-48 110-42v139H0V95Z"/>
                    </svg>

                    <a href="{{ route('recipes.show', $highlightRecipe) }}" class="home-aside-featured__photo">
                        <img
                            src="{{ $highlightRecipe->image_url }}"
                            alt="{{ $highlightRecipe->title }}"
                            width="260"
                            height="260"
                            loading="eager"
                            decoding="async"
                        >
                    </a>

                    <div class="home-aside-featured__content">
                        <span class="home-aside-featured__tag">{{ $highlightRecipe->category ?: 'Pilihan Minggu Ini' }}</span>
                        <h2 id="highlight-heading">{{ $highlightRecipe->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($highlightRecipe->description, 88) }}</p>

                        <div class="home-aside-featured__footer">
                            <span class="home-aside-featured__meta">{{ $highlightRecipe->cook_time_minutes ?: '-' }} menit · {{ $highlightRecipe->servings ?: '-' }} porsi</span>
                            <a
                                href="{{ route('recipes.show', $highlightRecipe) }}"
                                class="home-aside-featured__arrow"
                                aria-label="Buka resep {{ $highlightRecipe->title }}"
                            >
                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                            </a>
                        </div>
                    </div>
                </section>
            @endif

            <section class="home-aside-checklist" aria-labelledby="checklist-guide-heading">
                <div class="home-notepad__rings" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span><span></span>
                </div>

                <div class="home-notepad__top">
                    <div class="home-notepad__book" aria-hidden="true">
                        <svg viewBox="0 0 64 56" fill="none">
                            <path d="M8 12c8-3 16-2 24 4 8-6 16-7 24-4v32c-8-3-16-2-24 4-8-6-16-7-24-4V12Z" fill="#FFFDF9" stroke="#C8914B" stroke-width="2"/>
                            <path d="M32 16v32" stroke="#C8914B" stroke-width="2"/>
                            <path d="M15 26c-2-.4-3-1.8-3-3.4 0-1.9 1.5-3.4 3.4-3.6.7-1.8 2.4-3 4.4-3s3.7 1.2 4.4 3c1.9.2 3.4 1.7 3.4 3.6 0 1.6-1 3-3 3.4v4H15v-4Z" stroke="#C8914B" stroke-width="1.6"/>
                            <path d="M38 22h11M38 29h11M38 36h8" stroke="#D5B994" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <ul class="home-notepad__mini-list" aria-hidden="true">
                        <li><span class="home-notepad__box is-checked"></span><span class="home-notepad__bar"></span></li>
                        <li><span class="home-notepad__box"></span><span class="home-notepad__bar home-notepad__bar--short"></span></li>
                        <li><span class="home-notepad__box"></span><span class="home-notepad__bar"></span></li>
                    </ul>
                </div>

                <div class="home-notepad__body">
                    <h2 id="checklist-guide-heading">Belanja Bahan Lebih Terukur</h2>
                    <p>Centang bahan yang sudah tersedia di dapurmu. Bahan yang kurang otomatis masuk ke keranjang belanja.</p>

                    <div class="home-notepad__actions">
                        <a href="{{ route('recipes.index') }}" class="btn btn-primary btn-sm">Pilih Resep</a>
                        <span class="home-notepad__saved" x-show="savedCount > 0" x-cloak>
                            <span x-text="savedCount"></span> resep disimpan
                        </span>
                    </div>
                </div>

                {{-- Ilustrasi bumbu dapur segar (bawang merah, serai, cabai) --}}
                <svg class="home-notepad__spices" viewBox="0 0 180 96" fill="none" aria-hidden="true">
                    <path d="M98 76 164 26M106 82l64-44" stroke="#7A8F58" stroke-width="4" stroke-linecap="round"/>
                    <path d="M100 77c12-10 26-22 44-36" stroke="#C4D1A5" stroke-width="2" stroke-linecap="round"/>
                    <path d="M62 66c0 12-9 20-19 20s-19-8-19-20c0-11 12-22 19-28 7 6 19 17 19 28Z" fill="#C97B84" stroke="#8F4C55" stroke-width="1.6"/>
                    <path d="M84 72c0 9-7 15-15 15s-15-6-15-15c0-8 9-17 15-21 6 4 15 13 15 21Z" fill="#F5EBDC" stroke="#B79E80" stroke-width="1.5"/>
                    <path d="M114 84c18 2 34-2 46-12-10-4-26-2-46 12Z" fill="#B83B28"/>
                    <path d="M124 89c16 3 32 1 45-6-11-5-26-3-45 6Z" fill="#D44D36"/>
                </svg>
            </section>
        </aside>
    </div>

    {{-- Bagian 4: Koleksi Resep Lainnya --}}
    @if ($moreRecipes->isNotEmpty())
        <section class="home-section home-section--catalog" aria-labelledby="more-recipes-heading" x-data="homeRecipes()">
            <div class="home-section__heading">
                <div>
                    <h2 id="more-recipes-heading" class="section-title">Menu Pilihan Lainnya</h2>
                </div>
                <a href="{{ route('recipes.index') }}" class="home-section__link">Jelajahi semua resep</a>
            </div>

            <div class="grid-recipes">
                @foreach ($moreRecipes as $recipe)
                    <article class="card recipe-card">
                        <div class="recipe-card__media-wrap">
                            <a href="{{ route('recipes.show', $recipe) }}" class="home-popular-card__img-link">
                                <img
                                    class="recipe-card__media"
                                    src="{{ $recipe->image_url }}"
                                    alt="{{ $recipe->title }}"
                                    width="360"
                                    height="270"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>
                            <button
                                type="button"
                                class="home-fav-btn"
                                :class="{ 'is-saved': isSaved('{{ $recipe->slug }}') }"
                                :aria-pressed="isSaved('{{ $recipe->slug }}').toString()"
                                aria-label="Simpan {{ $recipe->title }} ke daftar favorit"
                                @click="toggleSave('{{ $recipe->slug }}')"
                            >
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-heart"/></svg>
                            </button>
                        </div>
                        <a href="{{ route('recipes.show', $recipe) }}" class="recipe-card__body home-popular-card__body">
                            <span class="badge home-card-badge">{{ $recipe->category ?: 'Resep rumahan' }}</span>
                            <h3 class="recipe-card__title">{{ $recipe->title }}</h3>
                            <p class="recipe-card__meta">
                                <span>{{ $recipe->cook_time_minutes ?: '-' }} menit</span>
                                <span>{{ $recipe->servings ?: '-' }} porsi</span>
                            </p>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            if (Alpine.data && !window.__klHomeRegistered) {
                window.__klHomeRegistered = true;
                Alpine.data('homeRecipes', () => ({
                    savedSlugs: JSON.parse(localStorage.getItem('kl_saved_recipes') || '[]'),
                    get savedCount() {
                        return this.savedSlugs.length;
                    },
                    isSaved(slug) {
                        return this.savedSlugs.includes(slug);
                    },
                    toggleSave(slug) {
                        if (this.isSaved(slug)) {
                            this.savedSlugs = this.savedSlugs.filter((s) => s !== slug);
                        } else {
                            this.savedSlugs = [...this.savedSlugs, slug];
                        }
                        localStorage.setItem('kl_saved_recipes', JSON.stringify(this.savedSlugs));
                    },
                    scrollCategories(direction) {
                        const track = this.$refs.catTrack;
                        if (!track) return;
                        const amount = Math.max(220, Math.round(track.clientWidth * 0.65));
                        track.scrollBy({ left: direction * amount, behavior: 'smooth' });
                    },
                }));
            }
        });
    </script>
@endpush
