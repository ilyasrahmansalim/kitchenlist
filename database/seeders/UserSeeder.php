<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('kitchenlist.seed_admin_password');
        $adminEmail = (string) config('kitchenlist.seed_admin_email', 'admin@kitchenlist.test');

        if (app()->environment('production') && strlen((string) $adminPassword) < 8) {
            $this->command?->warn('SEED_ADMIN_PASSWORD (min. 8 karakter) belum diisi di .env, akun admin dilewati.');

            return;
        }

        if ($adminEmail === '') {
            $this->command?->error('SEED_ADMIN_EMAIL wajib diisi. Seeder dihentikan untuk mencegah konfigurasi admin yang tidak aman.');

            return;
        }

        // Hanya akun yang ditentukan yang boleh menjadi admin setelah seeding.
        User::query()
            ->where('email', '!=', $adminEmail)
            ->update(['role' => User::ROLE_USER]);

        $this->make('Admin Kitchen List', $adminEmail, $adminPassword ?: 'password', User::ROLE_ADMIN);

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
