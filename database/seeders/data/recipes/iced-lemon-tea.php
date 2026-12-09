<?php

return [
    'title' => 'Iced Lemon Tea',
    'slug' => 'iced-lemon-tea',
    'category' => 'Drinks',
    'description' => 'Teh dingin dengan rasa lemon segar.',
    'servings' => 2,
    'cook_time_minutes' => 10,
    'image' => 'images/seed/recipes/iced-lemon-tea.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Teh celup', 'quantity' => 2, 'unit' => 'kantong', 'buy_quantity' => 1],
        ['ingredient' => 'Lemon', 'quantity' => 1, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Gula pasir', 'quantity' => 2, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Seduh teh dengan air panas selama 3–5 menit, lalu angkat kantong teh.'],
        ['title' => 'Langkah 2', 'body' => 'Masukkan gula selagi teh hangat dan aduk hingga larut.'],
        ['title' => 'Langkah 3', 'body' => 'Tambahkan air dingin dan biarkan teh menjadi lebih sejuk.'],
        ['title' => 'Langkah 4', 'body' => 'Peras setengah lemon ke dalam teh. Iris sisanya untuk hiasan.'],
        ['title' => 'Langkah 5', 'body' => 'Tuang ke gelas berisi es batu dan irisan lemon.'],
    ],
];
