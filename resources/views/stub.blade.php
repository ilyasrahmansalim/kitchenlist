@extends('layouts.app')

@section('title', $label)

@section('content')
    <div class="card card-pad stack">
        <h1 class="section-title">{{ $label }}</h1>
        <p class="muted">Halaman ini belum dikerjakan. Pemiliknya akan menggantinya segera.</p>
        <a href="{{ route('home') }}" class="btn btn-outline">Kembali ke beranda</a>
    </div>
@endsection
