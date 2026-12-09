<?php

return [
    'title' => 'Grilled Chicken Salad',
    'slug' => 'grilled-chicken-salad',
    'category' => 'Healthy Food',
    'description' => 'Salad sayur segar dengan ayam panggang.',
    'servings' => 2,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/grilled-chicken-salad.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Dada ayam', 'quantity' => 200, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Selada', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tomat ceri', 'quantity' => 8, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Mentimun', 'quantity' => 0.5, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Minyak zaitun', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Lemon', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1, 'note' => 'peras'],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Bumbui dada ayam dengan garam, lada, dan sedikit minyak zaitun.'],
        ['title' => 'Langkah 2', 'body' => 'Panggang ayam di wajan hingga matang merata. Istirahatkan sebentar sebelum diiris.'],
        ['title' => 'Langkah 3', 'body' => 'Cuci dan keringkan selada, tomat ceri, serta mentimun.'],
        ['title' => 'Langkah 4', 'body' => 'Campurkan sisa minyak zaitun dengan air lemon sebagai dressing.'],
        ['title' => 'Langkah 5', 'body' => 'Susun sayuran dalam mangkuk, tambahkan irisan ayam, lalu siram dressing.'],
        ['title' => 'Langkah 6', 'body' => 'Sajikan segera.'],
    ],
];
