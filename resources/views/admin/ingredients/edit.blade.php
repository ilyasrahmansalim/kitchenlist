@extends('layouts.admin')

@section('title', 'Ubah bahan baku')

@section('content')
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Toko</p>
            <h1>Ubah bahan baku</h1>
        </div>
    </header>

    <section class="admin-panel admin-ingredient-form">
        <form method="POST" action="{{ route('admin.ingredients.update', $ingredient) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.ingredients._form')
            <div class="admin-form-actions">
                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                <a class="btn btn-outline" href="{{ route('admin.ingredients.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
