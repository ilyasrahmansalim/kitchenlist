<?php

return [
    'title' => 'Chicken Popcorn',
    'slug' => 'chicken-popcorn',
    'category' => 'Snacks',
    'description' => 'Potongan ayam kecil berbalut tepung renyah.',
    'servings' => 2,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/chicken-popcorn.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Dada ayam', 'quantity' => 250, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tepung terigu', 'quantity' => 60, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tepung maizena', 'quantity' => 40, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 1, 'unit' => 'butir', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang putih bubuk', 'quantity' => 0.5, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Paprika bubuk', 'quantity' => 0.5, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Potong ayam menjadi kubus kecil dan keringkan permukaannya.'],
        ['title' => 'Langkah 2', 'body' => 'Bumbui ayam dengan bawang putih bubuk, paprika, garam, dan merica.'],
        ['title' => 'Langkah 3', 'body' => 'Siapkan campuran tepung terigu dan maizena. Kocok telur di mangkuk lain.'],
        ['title' => 'Langkah 4', 'body' => 'Celupkan ayam ke telur, lalu baluri campuran tepung hingga tertutup rata.'],
        ['title' => 'Langkah 5', 'body' => 'Goreng dengan api sedang sampai ayam matang dan keemasan.'],
        ['title' => 'Langkah 6', 'body' => 'Tiriskan dan sajikan dengan saus.'],
    ],
];
