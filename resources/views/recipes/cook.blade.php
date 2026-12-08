@extends('layouts.app')

@section('title', 'Tutorial · '.$recipe->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}?v={{ filemtime(public_path('css/pages/recipes.css')) }}">
@endpush

@section('content')
    <section class="recipe-tutorial" x-data='recipeTutorial(@json($steps))'>
        <a href="{{ route('recipes.show', $recipe) }}" class="recipe-tutorial__back">
            <span aria-hidden="true">‹</span> Kembali ke detail resep
        </a>

        <header class="recipe-tutorial__header">
            <span class="home-section__kicker">Tutorial memasak</span>
            <h1>{{ $recipe->title }}</h1>
            <p>Ikuti langkahnya satu per satu. Masak dengan santai, ya.</p>
        </header>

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
                        <span aria-hidden="true">◷</span>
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
                        ‹ Sebelumnya
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        @click="next()"
                        x-show="!isLast"
                        x-cloak
                    >
                        Langkah berikutnya <span aria-hidden="true">›</span>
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
                <span aria-hidden="true">🍲</span>
                <h2>Langkah memasak sedang disiapkan</h2>
                <p>Untuk resep ini, tutorialnya belum tersedia. Kamu bisa kembali ke detail resep.</p>
                <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-outline">Kembali ke detail resep</a>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('recipeTutorial', (steps) => ({
                steps,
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
