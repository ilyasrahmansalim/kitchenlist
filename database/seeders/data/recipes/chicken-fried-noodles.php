<?php

return [
    'title' => 'Chicken Fried Noodles',
    'slug' => 'chicken-fried-noodles',
    'category' => 'Main Course',
    'description' => 'Mi goreng ayam dengan sayuran dan kecap.',
    'servings' => 2,
    'cook_time_minutes' => 20,
    'image' => 'images/seed/recipes/chicken-fried-noodles.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Mi telur', 'quantity' => 2, 'unit' => 'porsi', 'buy_quantity' => 1],
        ['ingredient' => 'Dada ayam', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 1, 'unit' => 'butir', 'buy_quantity' => 1],
        ['ingredient' => 'Sawi hijau', 'quantity' => 1, 'unit' => 'ikat', 'buy_quantity' => 1, 'note' => 'kecil'],
        ['ingredient' => 'Bawang putih', 'quantity' => 2, 'unit' => 'siung', 'buy_quantity' => 1],
        ['ingredient' => 'Kecap manis', 'quantity' => 2, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Kecap asin', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Rebus mi sesuai petunjuk kemasan, tiriskan, lalu beri sedikit minyak.'],
        ['title' => 'Langkah 2', 'body' => 'Iris ayam, bawang putih, dan sawi.'],
        ['title' => 'Langkah 3', 'body' => 'Panaskan minyak, tumis bawang putih dan ayam hingga ayam matang.'],
        ['title' => 'Langkah 4', 'body' => 'Masukkan telur dan orak-arik.'],
        ['title' => 'Langkah 5', 'body' => 'Tambahkan sawi, mi, kecap manis, kecap asin, dan merica.'],
        ['title' => 'Langkah 6', 'body' => 'Aduk hingga bumbu merata dan sajikan.'],
    ],
];
