<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kitchen List') · Kitchen List</title>

    {{-- CSS murni (tanpa Vite/Node). Gaya global milik Nopal; gaya halaman di @push('styles'). --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
    @stack('styles')

    {{-- Alpine.js v3 via CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    <script>
        // Helper global: window.KL.post(url, data, method = 'POST') -> JSON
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
<body>
    @include('partials.navbar')

    <main class="container section">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
