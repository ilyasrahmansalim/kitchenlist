<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->latest()->paginate(15),
        ]);
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $newRole = $request->validated('role');

        if ($user->is(auth()->user()) && $newRole !== User::ROLE_ADMIN) {
            return back()->with('error', 'Kamu tidak dapat menurunkan role akunmu sendiri.');
        }

        if ($user->isAdmin() && $newRole !== User::ROLE_ADMIN && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin.');
        }

        // Role tidak fillable; perubahan hanya boleh lewat alur admin tervalidasi ini.
        $user->forceFill(['role' => $newRole])->save();

        return back()->with('status', 'Role '.$user->name.' berhasil diubah menjadi '.$newRole.'.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'Kamu tidak dapat menghapus akunmu sendiri.');
        }

        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak dapat dihapus. Tambahkan admin lain terlebih dahulu.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', 'Pengguna '.$name.' berhasil dihapus.');
    }
}
