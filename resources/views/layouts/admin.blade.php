<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin Kitchen List</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}?v={{ @filemtime(public_path('images/logo.svg')) }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}?v={{ @filemtime(public_path('css/pages/admin.css')) }}">
    @stack('styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('cart', { count: 0 });
        });
    </script>
</head>
<body class="admin-body">
    @include('partials.icons')
    @include('partials.page-decor')

    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>
    @include('partials.navbar')

    <main id="main-content" class="container section admin-main">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
