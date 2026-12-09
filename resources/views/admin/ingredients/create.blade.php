@extends('layouts.admin')

@section('title', 'Tambahkan bahan baku')

@section('content')
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Toko</p>
            <h1>Tambahkan bahan baku</h1>
        </div>
    </header>

    <section class="admin-panel admin-ingredient-form">
        <form method="POST" action="{{ route('admin.ingredients.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.ingredients._form', ['ingredient' => null])
            <div class="admin-form-actions">
                <button class="btn btn-primary" type="submit">Simpan bahan baku</button>
                <a class="btn btn-outline" href="{{ route('admin.ingredients.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
