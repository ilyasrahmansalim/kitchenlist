@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-recipes.css') }}?v={{ @filemtime(public_path('css/pages/admin-recipes.css')) }}">
@endpush

@section('title', 'Kelola Resep')

@section('content')
    <section class="admin-recipe">
        <header class="admin-recipe__header">
            <div>
                <p class="admin-recipe__eyebrow">Area admin</p>
                <h1 class="section-title">Kelola resep</h1>
                <p class="admin-recipe__intro">Tulis resep dan langkah memasaknya. Bahan resep dikelola di bagian terpisah.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.recipes.create') }}">Tambah resep</a>
        </header>

        <form class="admin-recipe__filters card card-pad" action="{{ route('admin.recipes.index') }}" method="GET">
            <div class="admin-recipe__search">
                <label class="sr-only" for="recipe-search">Cari judul atau kategori</label>
                <input
                    class="search-input"
                    id="recipe-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau kategori"
                >
            </div>
            <div class="admin-recipe__filter-status">
                <label class="sr-only" for="recipe-status">Status resep</label>
                <select class="input" id="recipe-status" name="status">
                    <option value="all" @selected($status === 'all')>Semua status</option>
                    <option value="published" @selected($status === 'published')>Tayang</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                </select>
            </div>
            <button class="btn btn-outline" type="submit">Terapkan</button>
        </form>

        @if ($recipes->isEmpty())
            <div class="admin-recipe__empty card card-pad">
                <h2 class="section-title">Belum ada resep</h2>
                <p class="muted">Mulai dengan menambahkan resep pertamamu.</p>
                <a class="btn btn-outline" href="{{ route('admin.recipes.create') }}">Tambah resep</a>
            </div>
        @else
            <div class="admin-recipe__list">
                @foreach ($recipes as $recipe)
                    <article class="admin-recipe-card card">
                        <img
                            class="admin-recipe-card__image"
                            src="{{ $recipe->image_url }}"
                            alt="Foto {{ $recipe->title }}"
                            width="160"
                            height="120"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="admin-recipe-card__details">
                            <div class="admin-recipe-card__heading">
                                <div>
                                    <h2>{{ $recipe->title }}</h2>
                                    <p class="admin-recipe-card__meta">
                                        {{ $recipe->category ?: 'Tanpa kategori' }}
                                        <span aria-hidden="true">·</span>
                                        {{ $recipe->servings }} porsi
                                    </p>
                                </div>
                                <span class="badge {{ $recipe->is_published ? 'admin-recipe-card__badge--published' : 'admin-recipe-card__badge--draft' }}">
                                    {{ $recipe->is_published ? 'Tayang' : 'Draf' }}
                                </span>
                            </div>
                            <div class="admin-recipe-card__actions">
                                <a class="btn btn-outline btn-sm" href="{{ route('admin.recipes.edit', $recipe) }}">Ubah resep</a>
                                <form
                                    action="{{ route('admin.recipes.destroy', $recipe) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus resep ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-text btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $recipes->links() }}
        @endif
    </section>
@endsection
