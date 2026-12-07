<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('kitchenlist.seed_admin_password');

        if (app()->environment('production') && strlen((string) $adminPassword) < 8) {
            $this->command?->warn('SEED_ADMIN_PASSWORD (min. 8 karakter) belum diisi di .env, akun admin dilewati.');

            return;
        }

        $this->make('Admin Kitchen List', 'admin@kitchenlist.test', $adminPassword ?: 'password', User::ROLE_ADMIN);

        // Akun uji hanya untuk lokal/staging, bukan produksi.
        if (! app()->environment('production')) {
            $this->make('Pengguna Uji', 'user@kitchenlist.test', 'password', User::ROLE_USER);
        }
    }

    private function make(string $name, string $email, string $password, string $role): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $name,
            'password' => $password,
            'role' => $role,
            'email_verified_at' => now(),
        ])->save();
    }
}
