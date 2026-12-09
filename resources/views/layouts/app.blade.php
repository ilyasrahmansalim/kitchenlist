<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kitchen List') · Kitchen List</title>

    {{-- CSS murni (tanpa Vite/Node). Gaya global di style.css; gaya halaman di @push('styles'). --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
    @stack('styles')

    {{-- Alpine.js v3 via CDN (defer, non-blocking) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    <script>
        window.KL = {
            loginUrl: @json(route('login')),
            async post(url, data = {}, method = 'POST') {
                const res = await fetch(url, {
                    method,
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(data),
                });
                if (res.status === 401) {
                    window.location.href = window.KL.loginUrl;
                    throw new Error('Masuk dulu ya, supaya belanjaanmu tersimpan.');
                }
                let json = null;
                try { json = await res.json(); } catch (e) {}
                if (!res.ok) {
                    throw new Error((json && json.message) || 'Ada kendala. Coba lagi sebentar lagi ya.');
                }
                return json;
            },
        };

        document.addEventListener('alpine:init', () => {
            Alpine.store('cart', { count: @json($cartCount ?? 0) });
        });
    </script>
</head>
<body class="has-bottom-nav">
    @include('partials.icons')

    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    {{-- Aksen bentuk organik lembut di sudut kanvas perkamen --}}
    <div class="page-decor" aria-hidden="true">
        <svg class="page-decor__corner page-decor__corner--tl" viewBox="0 0 220 220" fill="currentColor">
            <path d="M0 0h165c-10 42-48 70-88 94S18 148 0 190V0Z"/>
        </svg>
        <svg class="page-decor__corner page-decor__corner--bl" viewBox="0 0 220 220" fill="currentColor">
            <path d="M0 220V82c38 14 70 40 94 74 20 29 44 48 84 64H0Z"/>
        </svg>
        <svg class="page-decor__corner page-decor__corner--br" viewBox="0 0 240 220" fill="currentColor">
            <path d="M240 220H48c16-44 52-70 94-88 42-18 76-46 98-92v180Z"/>
        </svg>
    </div>

    @include('partials.navbar')

    <main id="main-content" class="container section">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.bottom-nav')

    @stack('scripts')
</body>
</html>
