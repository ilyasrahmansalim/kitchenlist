@extends('layouts.app')

@section('title', 'Daftar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}?v={{ @filemtime(public_path('css/pages/auth.css')) }}">
@endpush

@section('content')
<div class="auth-page">
    <section class="auth-card card" aria-labelledby="register-title">
        <div class="auth-card__header">
            <p class="auth-eyebrow">Mulai masak dengan tenang</p>
            <h1 id="register-title">Buat akun Kitchen List</h1>
            <p class="muted">Satu akun untuk resep, checklist bahan, dan pesananmu.</p>
        </div>

        <a href="{{ route('login.google') }}" class="btn btn-outline btn-block auth-google">
            <span aria-hidden="true">G</span>
            Daftar dengan Google
        </a>

        <div class="auth-divider"><span>atau dengan email</span></div>

        <form action="{{ route('register.store') }}" method="POST" class="stack">
            @csrf
            <div class="form-group">
                <label for="name" class="label">Nama</label>
                <input id="name" name="name" type="text" class="input" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" class="input" autocomplete="new-password" required>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="label">Ulangi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Buat akun</button>
        </form>

        <p class="auth-footnote">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </section>
</div>
@endsection
