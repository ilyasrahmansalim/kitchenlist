@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-recipes.css') }}?v={{ @filemtime(public_path('css/pages/admin-recipes.css')) }}">
@endpush

@section('title', 'Tambah Resep')

@section('content')
    <section class="admin-recipe">
        <header class="admin-recipe__header">
            <div>
                <p class="admin-recipe__eyebrow">Area admin</p>
                <h1 class="section-title">Tambah resep</h1>
                <p class="admin-recipe__intro">Lengkapi cerita resep dan langkah memasaknya. Bahan bisa ditambahkan setelah resep tersimpan.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('admin.recipes.index') }}">Kembali ke resep</a>
        </header>

        @include('admin.recipes._form', [
            'recipe' => $recipe,
            'steps' => $steps,
            'formAction' => route('admin.recipes.store'),
            'isEditing' => false,
        ])
    </section>
@endsection
