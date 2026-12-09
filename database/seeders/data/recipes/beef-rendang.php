<?php

return [
    'title' => 'Beef Rendang',
    'slug' => 'beef-rendang',
    'category' => 'Main Course',
    'description' => 'Daging sapi berbumbu rempah dan santan yang dimasak perlahan.',
    'servings' => 4,
    'cook_time_minutes' => 120,
    'image' => 'images/seed/recipes/beef-rendang.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Daging sapi', 'quantity' => 500, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Santan', 'quantity' => 600, 'unit' => 'ml', 'buy_quantity' => 2],
        ['ingredient' => 'Serai', 'quantity' => 2, 'unit' => 'batang', 'buy_quantity' => 1],
        ['ingredient' => 'Daun jeruk', 'quantity' => 4, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Daun kunyit', 'quantity' => 1, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Lengkuas', 'quantity' => 3, 'unit' => 'cm', 'buy_quantity' => 1],
        ['ingredient' => 'Bumbu rendang halus', 'quantity' => 150, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Potong daging sapi menjadi ukuran sedang.'],
        ['title' => 'Langkah 2', 'body' => 'Masukkan santan, bumbu halus, serai, daun jeruk, daun kunyit, dan lengkuas ke panci.'],
        ['title' => 'Langkah 3', 'body' => 'Masak sambil diaduk perlahan hingga mendidih agar santan tidak pecah.'],
        ['title' => 'Langkah 4', 'body' => 'Masukkan daging dan kecilkan api.'],
        ['title' => 'Langkah 5', 'body' => 'Masak perlahan sambil sesekali diaduk hingga daging empuk dan kuah menyusut.'],
        ['title' => 'Langkah 6', 'body' => 'Lanjutkan hingga bumbu mengental dan meresap. Pastikan daging matang sebelum disajikan.'],
    ],
];
