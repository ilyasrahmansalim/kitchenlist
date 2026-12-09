<?php

return [
    'title' => 'Ayam Kecap',
    'slug' => 'ayam-kecap',
    'category' => 'Main Course',
    'description' => 'Ayam dimasak dengan kecap manis dan bumbu aromatik.',
    'servings' => 3,
    'cook_time_minutes' => 35,
    'image' => 'images/seed/recipes/ayam-kecap.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Ayam potong', 'quantity' => 500, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Kecap manis', 'quantity' => 4, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang merah', 'quantity' => 5, 'unit' => 'butir', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang putih', 'quantity' => 3, 'unit' => 'siung', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang bombai', 'quantity' => 0.5, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Jahe', 'quantity' => 2, 'unit' => 'cm', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 2, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Iris bawang merah, bawang putih, bawang bombai, dan jahe.'],
        ['title' => 'Langkah 2', 'body' => 'Panaskan minyak, tumis semua bumbu hingga harum.'],
        ['title' => 'Langkah 3', 'body' => 'Masukkan ayam, aduk sampai permukaannya berubah warna.'],
        ['title' => 'Langkah 4', 'body' => 'Tambahkan kecap, air, garam, dan merica.'],
        ['title' => 'Langkah 5', 'body' => 'Tutup dan masak dengan api sedang-kecil sampai ayam matang dan bumbu meresap.'],
        ['title' => 'Langkah 6', 'body' => 'Koreksi rasa, lalu sajikan dengan nasi hangat.'],
    ],
];
