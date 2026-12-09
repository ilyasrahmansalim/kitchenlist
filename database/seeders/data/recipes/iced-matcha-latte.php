<?php

return [
    'title' => 'Iced Matcha Latte',
    'slug' => 'iced-matcha-latte',
    'category' => 'Drinks',
    'description' => 'Minuman matcha dingin dengan susu.',
    'servings' => 1,
    'cook_time_minutes' => 5,
    'image' => 'images/seed/recipes/iced-matcha-latte.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Bubuk matcha', 'quantity' => 2, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Susu cair', 'quantity' => 180, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Madu', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Gula pasir', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Ayak bubuk matcha ke dalam mangkuk kecil.'],
        ['title' => 'Langkah 2', 'body' => 'Tambahkan air hangat, lalu kocok hingga larut dan berbusa ringan.'],
        ['title' => 'Langkah 3', 'body' => 'Isi gelas dengan es batu dan tuangkan susu.'],
        ['title' => 'Langkah 4', 'body' => 'Tambahkan madu atau gula cair sesuai selera.'],
        ['title' => 'Langkah 5', 'body' => 'Tuang larutan matcha di atas susu dan aduk sebelum diminum.'],
    ],
];
