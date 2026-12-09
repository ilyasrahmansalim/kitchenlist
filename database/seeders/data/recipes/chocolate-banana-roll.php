<?php

return [
    'title' => 'Chocolate Banana Roll',
    'slug' => 'chocolate-banana-roll',
    'category' => 'Snacks',
    'description' => 'Pisang dan cokelat yang dibungkus kulit lumpia.',
    'servings' => 4,
    'cook_time_minutes' => 20,
    'image' => 'images/seed/recipes/chocolate-banana-roll.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Pisang', 'quantity' => 2, 'unit' => 'buah', 'buy_quantity' => 2],
        ['ingredient' => 'Kulit lumpia', 'quantity' => 8, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Meses', 'quantity' => 50, 'unit' => 'gram', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Cokelat batang', 'quantity' => 50, 'unit' => 'gram', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Keju parut', 'quantity' => 30, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Kupas pisang dan potong memanjang.'],
        ['title' => 'Langkah 2', 'body' => 'Letakkan pisang, cokelat, dan keju di atas kulit lumpia.'],
        ['title' => 'Langkah 3', 'body' => 'Lipat sisi kanan-kiri, gulung rapat, lalu rekatkan ujungnya dengan larutan tepung.'],
        ['title' => 'Langkah 4', 'body' => 'Panaskan minyak dengan api sedang.'],
        ['title' => 'Langkah 5', 'body' => 'Goreng gulungan hingga kulit keemasan dan renyah.'],
        ['title' => 'Langkah 6', 'body' => 'Tiriskan dan sajikan setelah sedikit dingin.'],
    ],
];
