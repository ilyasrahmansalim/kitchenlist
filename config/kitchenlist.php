<?php

return [
    // Ongkos kirim flat (Rupiah).
    'shipping_fee' => (int) env('SHIPPING_FEE', 10000),

    // Token route darurat /_sys/... (minimal 24 karakter, kosong = dinonaktifkan).
    'maintenance_token' => env('MAINTENANCE_TOKEN'),

    // Password akun admin awal (UserSeeder).
    'seed_admin_password' => env('SEED_ADMIN_PASSWORD'),

    // Email akun admin default (UserSeeder).
    'seed_admin_email' => env('SEED_ADMIN_EMAIL', 'admin@kitchenlist.test'),
];
