@extends('layouts.app')

@section('title', 'Profil')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}?v={{ @filemtime(public_path('css/pages/auth.css')) }}">
@endpush

@section('content')
<div class="profile-page">
    <section class="card card-pad profile-card" aria-labelledby="profile-title">
        <div class="auth-card__header">
            <p class="auth-eyebrow">Akunmu</p>
            <h1 id="profile-title">Profil dan alamat</h1>
            <p class="muted">Simpan data ini agar checkout jadi lebih cepat.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name" class="label">Nama</label>
                <input id="name" name="name" type="text" class="input" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="email" class="label">Email</label>
                <input id="email" type="email" class="input" value="{{ $user->email }}" disabled>
                <p class="form-hint">Email akun tidak dapat diubah dari halaman ini.</p>
            </div>

            <div class="form-group">
                <label for="phone" class="label">Nomor telepon</label>
                <input id="phone" name="phone" type="tel" class="input" value="{{ old('phone', $user->phone) }}" autocomplete="tel">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="address" class="label">Alamat lengkap</label>
                <textarea id="address" name="address" class="input" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                @error('address')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="profile-grid">
                <div class="form-group">
                    <label for="city" class="label">Kota</label>
                    <input id="city" name="city" type="text" class="input" value="{{ old('city', $user->city) }}" autocomplete="address-level2">
                    @error('city')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="postal_code" class="label">Kode pos</label>
                    <input id="postal_code" name="postal_code" type="text" class="input" value="{{ old('postal_code', $user->postal_code) }}" inputmode="numeric" autocomplete="postal-code">
                    @error('postal_code')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        </form>
    </section>
</div>
@endsection
