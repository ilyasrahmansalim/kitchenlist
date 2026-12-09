@extends('layouts.app')

@section('title', $recipe->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <section class="recipe-detail" x-data='recipeChecklist(@json($checklistPayload))'>
        <nav class="recipe-detail__breadcrumb" aria-label="Navigasi halaman">
            <a href="{{ route('recipes.index') }}">Katalog resep</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $recipe->title }}</span>
        </nav>

        <header class="recipe-detail__overview card">
            <img
                class="recipe-detail__image"
                src="{{ $recipe->image_url }}"
                alt="{{ $recipe->title }}"
                width="960"
                height="640"
                fetchpriority="high"
            >
            <div class="recipe-detail__intro">
                <span class="badge">{{ $recipe->category ?: 'Resep rumahan' }}</span>
                <h1>{{ $recipe->title }}</h1>
                @if ($recipe->description)
                    <p class="recipe-detail__description">{{ $recipe->description }}</p>
                @endif
                <dl class="recipe-detail__meta">
                    <div>
                        <dt>Waktu memasak</dt>
                        <dd>
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-clock"/></svg>
                            <span>{{ $recipe->cook_time_minutes ?: '-' }} menit</span>
                        </dd>
                    </div>
                    <div>
                        <dt>Porsi</dt>
                        <dd>
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-users"/></svg>
                            <span>{{ $recipe->servings ?: '-' }} orang</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </header>

        <div class="recipe-detail__content">
            <section class="recipe-detail__checklist card" aria-labelledby="recipe-ingredients-title">
                <div class="recipe-detail__section-heading">
                    <div>
                        <span class="home-section__kicker">Siapkan sebelum mulai</span>
                        <h2 id="recipe-ingredients-title" class="section-title">Bahan-bahan</h2>
                    </div>
                    <p class="recipe-detail__ingredient-count">
                        <strong x-text="missing.length"></strong>
                        <span>bahan perlu dibeli</span>
                    </p>
                </div>

                <p class="recipe-detail__helper">Centang bahan yang sudah ada di rumahmu.</p>

                <label class="recipe-detail__select-all">
                    <input
                        x-ref="selectAll"
                        type="checkbox"
                        :checked="allOwned"
                        :disabled="recipe.ingredients.length === 0"
                        @change="toggleAll($event.target.checked)"
                        x-effect="$refs.selectAll.indeterminate = someOwned"
                    >
                    <span>
                        <strong>Saya sudah punya semua bahan</strong>
                        <small>Centang untuk memilih semua bahan sekaligus.</small>
                    </span>
                </label>

                <template x-for="ingredient in recipe.ingredients" :key="ingredient.id">
                    <label class="check-item recipe-detail__ingredient">
                        <input
                            type="checkbox"
                            :value="ingredient.id"
                            x-model.number="owned"
                        >
                        <span class="recipe-detail__ingredient-copy">
                            <span class="recipe-detail__ingredient-name"
                                x-text="formatIngredient(ingredient)"></span>
                            <small x-show="ingredient.note" x-text="ingredient.note" x-cloak></small>
                        </span>
                    </label>
                </template>

                <p class="recipe-detail__empty" x-show="recipe.ingredients.length === 0" x-cloak>
                    Resep ini belum memiliki daftar bahan.
                </p>

                <div class="recipe-detail__purchase">
                    <div class="recipe-detail__purchase-info" aria-live="polite">
                        <span class="recipe-detail__purchase-label">Perkiraan belanja</span>
                        <strong
                            class="recipe-detail__purchase-total"
                            x-show="hasPrices"
                            x-text="rupiah(estimatedTotal)"
                        ></strong>
                        <strong
                            class="recipe-detail__purchase-total"
                            x-show="!hasPrices"
                            x-cloak
                        >Harga belum tersedia</strong>
                    </div>
                    <button
                        type="button"
                        class="btn btn-primary"
                        :disabled="busy"
                        @click="continueCooking()"
                    >
                        <span x-text="busy ? 'Menyiapkan...' : 'Lanjut masak'"></span>
                    </button>
                </div>

                <p class="field-error" x-show="error" x-text="error" x-cloak role="alert"></p>

                <div
                    class="recipe-detail__purchase-modal"
                    x-show="showPurchaseChoice"
                    x-transition.opacity
                    x-cloak
                    @click.self="showPurchaseChoice = false"
                    @keydown.escape.window="showPurchaseChoice = false"
                >
                    <section class="recipe-detail__purchase-dialog card" role="dialog" aria-modal="true" aria-labelledby="purchase-choice-title">
                        <span class="home-section__kicker">Persiapan masak</span>
                        <h2 id="purchase-choice-title">Mau belanja bahan sekarang?</h2>
                        <p>
                            Ada <strong x-text="missing.length"></strong> bahan yang belum kamu punya.
                            Kamu bisa memasukkannya ke keranjang atau lanjut memasak dulu.
                        </p>
                        <p class="recipe-detail__purchase-dialog-total" x-show="hasPrices" x-cloak>
                            Perkiraan belanja <strong x-text="rupiah(estimatedTotal)"></strong>
                        </p>
                        <div class="recipe-detail__purchase-dialog-actions">
                            <button type="button" class="btn btn-primary" @click="buyNow()" :disabled="busy">
                                <span x-text="busy ? 'Menyiapkan keranjang...' : 'Beli sekarang'"></span>
                            </button>
                            <button type="button" class="btn btn-outline" @click="continueWithoutBuying()" :disabled="busy">
                                Nanti saja, mulai memasak
                            </button>
                        </div>
                        <p class="field-error" x-show="error" x-text="error" x-cloak role="alert"></p>
                    </section>
                </div>
            </section>

            <aside class="recipe-detail__aside">
                <div class="recipe-detail__tip">
                    <span class="recipe-detail__tip-icon" aria-hidden="true">
                        <svg class="icon"><use href="#i-chef-hat"/></svg>
                    </span>
                    <h2>Masak dengan santai</h2>
                    <p>Pastikan bahan sudah siap, lalu ikuti langkah memasak satu per satu.</p>
                </div>
            </aside>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('recipeChecklist', (recipe) => ({
                recipe,
                owned: [],
                busy: false,
                error: '',
                showPurchaseChoice: false,
                get missing() {
                    return this.recipe.ingredients.filter((ingredient) => !this.owned.includes(ingredient.id));
                },
                get allOwned() {
                    return this.recipe.ingredients.length > 0
                        && this.recipe.ingredients.every((ingredient) => this.owned.includes(ingredient.id));
                },
                get someOwned() {
                    return this.owned.length > 0 && !this.allOwned;
                },
                get hasPrices() {
                    return this.missing.every((ingredient) => ingredient.price !== null);
                },
                get estimatedTotal() {
                    return this.missing.reduce((total, ingredient) => {
                        return total + ingredient.price * ingredient.buy_quantity;
                    }, 0);
                },
                rupiah(amount) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
                },
                formatIngredient(ingredient) {
                    const quantity = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 })
                        .format(Number(ingredient.quantity));

                    return quantity + ' ' + ingredient.unit + ' ' + ingredient.name;
                },
                toggleAll(checked) {
                    this.owned = checked
                        ? this.recipe.ingredients.map((ingredient) => ingredient.id)
                        : [];
                },
                async continueCooking() {
                    if (this.busy || this.showPurchaseChoice) return;

                    if (this.missing.length === 0) {
                        window.location.href = this.recipe.cook_url;
                        return;
                    }

                    this.error = '';
                    this.showPurchaseChoice = true;
                },
                continueWithoutBuying() {
                    this.showPurchaseChoice = false;
                    window.location.href = this.recipe.cook_url;
                },
                async buyNow() {
                    if (this.busy) return;

                    this.busy = true;
                    this.error = '';

                    try {
                        const response = await window.KL.post(this.recipe.cart_url, {
                            recipe_id: this.recipe.id,
                            missing_ingredient_ids: this.missing.map((ingredient) => ingredient.id),
                        });

                        Alpine.store('cart').count = response.cart_count;
                        window.location.href = response.next_url;
                    } catch (error) {
                        this.error = error instanceof Error
                            ? error.message
                            : 'Ada kendala saat menyiapkan bahan. Coba lagi ya.';
                        this.busy = false;
                    }
                },
            }));
        });
    </script>
@endpush
