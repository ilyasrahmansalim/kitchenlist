@extends('layouts.app')

@section('title', 'Tutorial · '.$recipe->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <section class="recipe-tutorial" x-data='recipeTutorial(@json($steps), @json($ingredients))'>
        <a href="{{ route('recipes.show', $recipe) }}" class="recipe-tutorial__back">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-left"/></svg>
            <span>Kembali ke detail resep</span>
        </a>

        <header class="recipe-tutorial__header">
            <span class="home-section__kicker">Tutorial memasak</span>
            <h1>{{ $recipe->title }}</h1>
            <p>Ikuti langkahnya satu per satu. Masak dengan santai, ya.</p>
        </header>

        <div class="recipe-tutorial__layout">
            <div class="recipe-tutorial__main">
                @if (count($steps) > 0)
                    <div class="recipe-tutorial__card card" x-cloak>
                        <div class="recipe-tutorial__progress">
                            <div class="recipe-tutorial__progress-label">
                                <span>Langkah <strong x-text="currentStep + 1"></strong> dari {{ count($steps) }}</span>
                                <span x-text="Math.round(progress) + '%'"></span>
                            </div>
                            <div
                                class="recipe-tutorial__progress-track"
                                role="progressbar"
                                aria-label="Progres tutorial memasak"
                                aria-valuemin="1"
                                aria-valuemax="{{ count($steps) }}"
                                :aria-valuenow="currentStep + 1"
                            >
                                <span class="recipe-tutorial__progress-fill" :style="'width: ' + progress + '%'"></span>
                            </div>
                        </div>

                        <article class="recipe-tutorial__step" aria-live="polite">
                            <span class="recipe-tutorial__step-number" x-text="'LANGKAH ' + (currentStep + 1)"></span>
                            <h2 x-text="current.title"></h2>
                            <p class="recipe-tutorial__step-body" x-text="current.body"></p>
                            <p class="recipe-tutorial__duration" x-show="current.duration_minutes" x-cloak>
                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-clock"/></svg>
                                <span x-text="current.duration_minutes + ' menit'"></span>
                            </p>
                        </article>

                        <div class="recipe-tutorial__navigation">
                            <button
                                type="button"
                                class="btn btn-outline"
                                @click="previous()"
                                :disabled="isFirst"
                                aria-label="Kembali ke langkah sebelumnya"
                            >
                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-chevron-left"/></svg>
                                <span>Sebelumnya</span>
                            </button>

                            <button
                                type="button"
                                class="btn btn-primary"
                                @click="next()"
                                x-show="!isLast"
                                x-cloak
                            >
                                <span>Langkah berikutnya</span>
                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-chevron-right"/></svg>
                            </button>

                            <a
                                href="{{ route('recipes.show', $recipe) }}"
                                class="btn btn-primary"
                                x-show="isLast"
                                x-cloak
                            >
                                Selesai memasak
                            </a>
                        </div>
                    </div>
                @else
                    <div class="recipe-tutorial__empty">
                        <span class="home-empty__icon" aria-hidden="true">
                            <svg class="icon icon--lg"><use href="#i-chef-hat"/></svg>
                        </span>
                        <h2>Langkah memasak sedang disiapkan</h2>
                        <p>Untuk resep ini, tutorialnya belum tersedia. Kamu bisa kembali ke detail resep.</p>
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-outline">Kembali ke detail resep</a>
                    </div>
                @endif
            </div>

            <aside class="recipe-tutorial__ingredients card" aria-labelledby="tutorial-ingredients-title">
                <h2 id="tutorial-ingredients-title">Bahan yang disiapkan</h2>
                <p class="muted">Bahan akan tercoret saat sudah disebut dalam langkah yang kamu ikuti.</p>
                @if (count($ingredients) > 0)
                    <ul class="recipe-tutorial__ingredient-list">
                        <template x-for="ingredient in ingredients" :key="ingredient.name">
                            <li class="recipe-tutorial__ingredient" :class="{ 'is-used': isUsed(ingredient) }">
                                <span class="recipe-tutorial__ingredient-check" aria-hidden="true">
                                    <svg class="icon icon--sm" x-show="isUsed(ingredient)" x-cloak><use href="#i-check"/></svg>
                                </span>
                                <span class="recipe-tutorial__ingredient-copy">
                                    <span x-text="formatIngredient(ingredient)"></span>
                                    <small x-show="ingredient.note" x-text="ingredient.note" x-cloak></small>
                                </span>
                            </li>
                        </template>
                    </ul>
                @else
                    <p class="recipe-tutorial__ingredients-empty">Daftar bahan belum tersedia untuk resep ini.</p>
                @endif
            </aside>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('recipeTutorial', (steps, ingredients) => ({
                steps,
                ingredients,
                currentStep: 0,
                get current() {
                    return this.steps[this.currentStep];
                },
                get isFirst() {
                    return this.currentStep === 0;
                },
                get isLast() {
                    return this.currentStep === this.steps.length - 1;
                },
                get progress() {
                    return this.steps.length === 0
                        ? 0
                        : ((this.currentStep + 1) / this.steps.length) * 100;
                },
                normalize(value) {
                    return String(value)
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .toLocaleLowerCase('id-ID');
                },
                ingredientKeywords(ingredient) {
                    const name = this.normalize(ingredient.name);
                    const aliases = {
                        'telur ayam': ['telur'],
                        'dada ayam': ['ayam'],
                        'ayam potong': ['ayam'],
                        'fillet salmon': ['salmon'],
                        'daging sapi cincang': ['daging cincang', 'daging'],
                        'daging cincang matang': ['daging cincang', 'daging'],
                        'minyak goreng': ['minyak'],
                        'minyak zaitun': ['minyak zaitun', 'minyak'],
                        'susu cair': ['susu'],
                        'gula pasir': ['gula'],
                        'tepung terigu': ['terigu', 'tepung'],
                        'tepung maizena': ['maizena'],
                        'tepung beras': ['tepung beras'],
                        'tepung bumbu': ['tepung bumbu'],
                        'bawang putih bubuk': ['bawang putih'],
                        'merica bubuk': ['merica', 'lada'],
                        'kecap manis': ['kecap'],
                        'kecap asin': ['kecap'],
                        'nasi putih': ['nasi'],
                        'cokelat batang': ['cokelat'],
                        'dark chocolate': ['cokelat'],
                        'meses': ['cokelat'],
                        'bumbu rendang halus': ['bumbu rendang', 'bumbu halus'],
                        'keju parmesan': ['parmesan'],
                        'keju parut': ['keju'],
                        'cream cheese': ['cream cheese'],
                        'yogurt plain': ['yogurt'],
                        'rolled oats': ['oats'],
                        'sawi hijau': ['sawi'],
                        'tomat ceri': ['tomat'],
                        'cabai merah': ['cabai'],
                        'cabai rawit': ['cabai'],
                        'daun bawang': ['daun bawang'],
                        'sirup merah': ['sirup'],
                        'bubuk matcha': ['matcha'],
                        'teh celup': ['teh'],
                        'edamame kupas': ['edamame'],
                        'pisang raja': ['pisang'],
                    };
                    const keywords = [name, ...(aliases[name] || [])];
                    return [...new Set(keywords)].filter((keyword) => keyword.length >= 3);
                },
                isUsed(ingredient) {
                    const text = this.normalize(
                        this.steps
                            .slice(0, this.currentStep + 1)
                            .map((step) => ((step.title || '') + ' ' + (step.body || '')))
                            .join(' ')
                    );

                    return this.ingredientKeywords(ingredient).some((keyword) => {
                        const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                        return new RegExp('(^|[^a-z0-9])' + escaped + '([^a-z0-9]|$)').test(text);
                    });
                },
                formatIngredient(ingredient) {
                    const quantity = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 })
                        .format(Number(ingredient.quantity));

                    return quantity + ' ' + ingredient.unit + ' ' + ingredient.name;
                },
                previous() {
                    if (!this.isFirst) this.currentStep -= 1;
                },
                next() {
                    if (!this.isLast) this.currentStep += 1;
                },
            }));
        });
    </script>
@endpush
