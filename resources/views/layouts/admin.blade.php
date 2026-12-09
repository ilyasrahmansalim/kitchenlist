<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin Kitchen List</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}?v={{ @filemtime(public_path('css/pages/admin.css')) }}">
    @stack('styles')
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <a class="admin-sidebar__brand" href="{{ route('admin.dashboard') }}">Kitchen List</a>
            <nav class="admin-sidebar__nav">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
                <a class="{{ request()->routeIs('admin.ingredients.*') ? 'is-active' : '' }}" href="{{ route('admin.ingredients.index') }}">
                    Toko
                </a>
                <a class="{{ request()->routeIs('admin.recipes.*') ? 'is-active' : '' }}" href="{{ route('admin.recipes.index') }}">
                    Resep
                </a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">
                    Pesanan
                    @if(($pendingOrderCount ?? 0) > 0)
                        <span class="badge">{{ $pendingOrderCount }}</span>
                    @endif
                </a>
            </nav>
            <a class="admin-sidebar__back" href="{{ route('home') }}">Kembali ke situs</a>
        </aside>

        <main class="admin-main">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
