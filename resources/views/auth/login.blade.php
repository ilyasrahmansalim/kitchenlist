@extends('layouts.app')

@section('title', 'Masuk')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}?v={{ @filemtime(public_path('css/pages/auth.css')) }}">
@endpush

@section('content')
<div class="auth-page">
    <section class="auth-card card" aria-labelledby="login-title">
        <div class="auth-card__header">
            <p class="auth-eyebrow">Selamat datang kembali</p>
            <h1 id="login-title">Masuk ke Kitchen List</h1>
            <p class="muted">Simpan resep dan lanjutkan belanja bahanmu.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <a href="{{ route('login.google') }}" class="btn btn-outline btn-block auth-google">
            <span aria-hidden="true">G</span>
            Masuk dengan Google
        </a>

        <div class="auth-divider"><span>atau dengan email</span></div>

        <form action="{{ route('login.store') }}" method="POST" class="stack">
            @csrf
            <div class="form-group">
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" class="input" autocomplete="current-password" required>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <label class="auth-check">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <p class="auth-footnote">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </section>
</div>
@endsection
