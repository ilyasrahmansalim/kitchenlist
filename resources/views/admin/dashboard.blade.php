@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<<<<<<< HEAD
<div class="admin-heading">
    <div>
        <p class="admin-eyebrow">Ruang kerja admin</p>
        <h1 class="section-title">Dashboard</h1>
        <p class="muted">Pantau isi Kitchen List dan kelola akses tim.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Kelola pengguna</a>
</div>

<section class="admin-stats" aria-label="Ringkasan data">
    <article class="card card-pad admin-stat"><span class="muted">Pengguna</span><strong>{{ $stats['users'] }}</strong></article>
    <article class="card card-pad admin-stat"><span class="muted">Admin</span><strong>{{ $stats['admins'] }}</strong></article>
    <article class="card card-pad admin-stat"><span class="muted">Resep</span><strong>{{ $stats['recipes'] }}</strong></article>
    <article class="card card-pad admin-stat"><span class="muted">Bahan</span><strong>{{ $stats['ingredients'] }}</strong></article>
    <article class="card card-pad admin-stat"><span class="muted">Pesanan</span><strong>{{ $stats['orders'] }}</strong></article>
</section>

<section class="card card-pad admin-panel">
    <div class="admin-panel__heading">
        <div><h2>Pengguna terbaru</h2><p class="muted">Akun yang baru terdaftar di Kitchen List.</p></div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Lihat semua</a>
    </div>
    <div class="admin-table-wrap">
        <table class="table admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr></thead>
            <tbody>
                @forelse ($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge">{{ $user->role }}</span></td>
                        <td>{{ $user->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
=======
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Ringkasan toko</p>
            <h1>Dashboard Admin</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.ingredients.create') }}">Tambah bahan</a>
    </header>

    <section class="admin-stat-grid" aria-label="Ringkasan data">
        <article class="admin-stat-card">
            <span class="admin-stat-card__label">Total resep</span>
            <strong class="admin-stat-card__value">{{ number_format($stats['recipes'], 0, ',', '.') }}</strong>
            <span class="muted">{{ $stats['published_recipes'] }} resep aktif</span>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-card__label">Bahan</span>
            <strong class="admin-stat-card__value">{{ number_format($stats['ingredients'], 0, ',', '.') }}</strong>
            <span class="muted">{{ $stats['active_ingredients'] }} bahan tersedia</span>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-card__label">Pesanan</span>
            <strong class="admin-stat-card__value">{{ number_format($stats['orders'], 0, ',', '.') }}</strong>
            <span class="muted">{{ $stats['pending_orders'] }} menunggu diproses</span>
        </article>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel" aria-labelledby="recent-orders-title">
            <div class="admin-panel__header">
                <h2 id="recent-orders-title">Pesanan terbaru</h2>
                <a class="btn btn-text btn-sm" href="{{ route('admin.orders.index') }}">Lihat semua</a>
            </div>

            @if($recentOrders->isEmpty())
                <p class="admin-empty">Belum ada pesanan masuk.</p>
            @else
                <div class="admin-table-wrap">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Penerima</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a>
                                    </td>
                                    <td>{{ $order->recipient_name }}</td>
                                    <td>@rupiah($order->total)</td>
                                    <td><span class="badge">{{ $order->status_label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="admin-panel" aria-labelledby="low-stock-title">
            <div class="admin-panel__header">
                <h2 id="low-stock-title">Stok perlu dicek</h2>
                <a class="btn btn-text btn-sm" href="{{ route('admin.ingredients.index') }}">Kelola</a>
            </div>

            @if($lowStockIngredients->isEmpty())
                <p class="admin-empty">Stok bahan masih cukup.</p>
            @else
                <ul class="admin-stock-list">
                    @foreach($lowStockIngredients as $ingredient)
                        <li>
                            <a href="{{ route('admin.ingredients.edit', $ingredient) }}">{{ $ingredient->name }}</a>
                            <strong>{{ $ingredient->stock }} {{ $ingredient->unit }}</strong>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
>>>>>>> ff3a70e291e86fdc196a6a88a39478bf309b621a
@endsection
