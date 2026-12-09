@extends('layouts.admin')

@section('title', 'Toko')

@section('content')
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Kelola persediaan</p>
            <h1>Toko</h1>
        </div>
        <div class="admin-page-header__actions">
            <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>
        </div>
    </header>

    <section class="admin-panel" aria-label="Daftar bahan baku">
        <div class="admin-ingredient-toolbar">
            <a class="btn btn-primary" href="{{ route('admin.ingredients.create') }}">Tambahkan bahan baku</a>

            <form class="admin-ingredient-search" method="GET" action="{{ route('admin.ingredients.index') }}">
                <label class="sr-only" for="ingredient-search">Cari nama bahan baku</label>
                <input
                    class="input"
                    id="ingredient-search"
                    name="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari bahan baku"
                >

                <label class="sr-only" for="ingredient-category">Pilih kategori bahan baku</label>
                <select class="input" id="ingredient-category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                <button class="btn btn-outline" type="submit">Cari</button>
                @if(($filters['search'] ?? '') !== '' || ($filters['category'] ?? '') !== '')
                    <a class="btn btn-text" href="{{ route('admin.ingredients.index') }}">Atur ulang</a>
                @endif
            </form>
        </div>

        @if($ingredients->isEmpty())
            <p class="admin-empty">
                @if(($filters['search'] ?? '') !== '' || ($filters['category'] ?? '') !== '')
                    Belum ada bahan baku yang cocok. Coba kata kunci atau kategori lain.
                @else
                    Belum ada bahan baku. Tambahkan bahan pertama untuk mulai mengelola persediaan.
                @endif
            </p>
        @else
            <div class="admin-table-wrap">
                <table class="table admin-table admin-ingredient-table">
                    <thead>
                        <tr>
                            <th scope="col">Bahan baku</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok dan pengaturan</th>
                            <th scope="col"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ingredients as $ingredient)
                            <tr>
                                <td data-label="Bahan baku">
                                    <div class="admin-ingredient-item">
                                        <img
                                            src="{{ $ingredient->image_url }}"
                                            alt=""
                                            width="56"
                                            height="56"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                        <div>
                                            <strong>{{ $ingredient->name }}</strong>
                                            <span>{{ $ingredient->unit }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Kategori">
                                    <span class="badge">{{ $ingredient->category ?: 'Tanpa kategori' }}</span>
                                </td>
                                <td data-label="Harga">@rupiah($ingredient->price)</td>
                                <td data-label="Stok dan pengaturan">
                                    <div class="admin-stock-value">
                                        <strong>{{ number_format($ingredient->stock, 0, ',', '.') }}</strong>
                                        <span>{{ $ingredient->unit }}</span>
                                    </div>
                                    <form
                                        class="admin-stock-adjust"
                                        method="POST"
                                        action="{{ route('admin.ingredients.stock', $ingredient) }}"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="stock-quantity-{{ $ingredient->id }}">
                                            Jumlah perubahan stok untuk {{ $ingredient->name }}
                                        </label>
                                        <input
                                            class="input"
                                            id="stock-quantity-{{ $ingredient->id }}"
                                            name="quantity"
                                            type="number"
                                            min="1"
                                            max="4294967295"
                                            value="1"
                                            required
                                        >
                                        <button
                                            class="admin-stock-adjust__button"
                                            type="submit"
                                            name="adjustment"
                                            value="add"
                                            aria-label="Tambah stok {{ $ingredient->name }}"
                                            title="Tambah stok"
                                        >+</button>
                                        <button
                                            class="admin-stock-adjust__button"
                                            type="submit"
                                            name="adjustment"
                                            value="subtract"
                                            aria-label="Kurangi stok {{ $ingredient->name }}"
                                            title="Kurangi stok"
                                        >−</button>
                                    </form>
                                </td>
                                <td data-label="Aksi">
                                    <a class="btn btn-outline btn-sm" href="{{ route('admin.ingredients.edit', $ingredient) }}">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="admin-ingredient-pagination">
                <span class="muted">
                    {{ $ingredients->firstItem() }}–{{ $ingredients->lastItem() }} dari {{ $ingredients->total() }} bahan
                </span>
                {{ $ingredients->links() }}
            </div>
        @endif
    </section>
@endsection
