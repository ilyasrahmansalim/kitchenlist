<?php

return [
    'title' => 'Mini Egg Martabak',
    'slug' => 'mini-egg-martabak',
    'category' => 'Snacks',
    'description' => 'Martabak telur mini dengan daun bawang.',
    'servings' => 4,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/mini-egg-martabak.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Kulit lumpia', 'quantity' => 8, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 2, 'unit' => 'butir', 'buy_quantity' => 2],
        ['ingredient' => 'Daun bawang', 'quantity' => 2, 'unit' => 'batang', 'buy_quantity' => 1],
        ['ingredient' => 'Daging cincang matang', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Iris daun bawang tipis-tipis.'],
        ['title' => 'Langkah 2', 'body' => 'Kocok telur bersama daun bawang, daging cincang matang, garam, dan merica.'],
        ['title' => 'Langkah 3', 'body' => 'Letakkan kulit lumpia di piring datar.'],
        ['title' => 'Langkah 4', 'body' => 'Isi bagian tengah dengan adonan secukupnya, lalu lipat rapat berbentuk amplop.'],
        ['title' => 'Langkah 5', 'body' => 'Goreng dengan api sedang hingga kedua sisi kecokelatan dan bagian dalam matang.'],
        ['title' => 'Langkah 6', 'body' => 'Tiriskan dan sajikan hangat.'],
    ],
];
