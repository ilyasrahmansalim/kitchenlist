<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Kitchen List</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}?v={{ @filemtime(public_path('css/pages/admin.css')) }}">
    @stack('styles')
</head>
<body>
    <header class="admin-header">
        <div class="container admin-header__inner">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">Kitchen List · Admin</a>
            <nav class="admin-nav" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-text">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-text">Pengguna</a>
                <a href="{{ route('admin.recipes.index') }}" class="btn btn-text">Resep</a>
                <a href="{{ route('admin.ingredients.index') }}" class="btn btn-text">Bahan</a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-text">Pesanan</a>
                <a href="{{ route('home') }}" class="btn btn-outline btn-sm">Lihat situs</a>
            </nav>
        </div>
    </header>

    <main class="container section admin-main">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container"><p class="muted">Panel admin Kitchen List</p></div>
    </footer>
</body>
</html>
