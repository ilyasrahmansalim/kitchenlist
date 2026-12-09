@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="admin-heading">
    <div>
        <p class="admin-eyebrow">Akses dan keamanan</p>
        <h1 class="section-title">Kelola pengguna</h1>
        <p class="muted">Atur siapa yang dapat mengakses panel admin.</p>
    </div>
</div>

<section class="card card-pad admin-panel">
    <div class="admin-table-wrap">
        <table class="table admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Role saat ini</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'admin-badge' : '' }}">{{ $user->role }}</span></td>
                        <td>{{ $user->created_at?->format('d M Y') }}</td>
                        <td>
                            @if ($user->is(auth()->user()))
                                <span class="muted">Akunmu</span>
                            @else
                                <div class="admin-user-actions">
                                    <form action="{{ route('admin.users.role', $user) }}" method="POST" class="admin-role-form">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="role-{{ $user->id }}">Role {{ $user->name }}</label>
                                        <select id="role-{{ $user->id }}" name="role" class="input input-sm">
                                            <option value="user" @selected($user->role === 'user')>User</option>
                                            <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</section>
@endsection
