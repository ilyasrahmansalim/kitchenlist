@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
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
@endsection
