@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/recipes.css') }}">
@endpush

@section('content')
    {{-- Milik Farhan: ganti dengan beranda sebenarnya. --}}
    <section class="card promoted card-pad stack">
        <h1 class="section-title">Mau masak apa hari ini?</h1>
        <p>Pilih resep, centang bahan yang sudah ada di rumah, sisanya masuk keranjang.</p>
        <div class="row">
            <a href="{{ route('recipes.index') }}" class="btn btn-primary">Lihat resep</a>
        </div>
    </section>
@endsection
