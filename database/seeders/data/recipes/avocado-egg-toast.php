<?php

return [
    'title' => 'Avocado Egg Toast',
    'slug' => 'avocado-egg-toast',
    'category' => 'Breakfast',
    'description' => 'Roti panggang dengan alpukat lembut dan telur.',
    'servings' => 1,
    'cook_time_minutes' => 15,
    'image' => 'images/seed/recipes/avocado-egg-toast.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Roti tawar', 'quantity' => 2, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Alpukat', 'quantity' => 1, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 1, 'unit' => 'butir', 'buy_quantity' => 1],
        ['ingredient' => 'Lemon', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'peras'],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Mentega', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Panggang roti hingga kecokelatan.'],
        ['title' => 'Langkah 2', 'body' => 'Haluskan alpukat dengan air lemon, garam, dan lada.'],
        ['title' => 'Langkah 3', 'body' => 'Masak telur sesuai selera menggunakan sedikit minyak atau mentega.'],
        ['title' => 'Langkah 4', 'body' => 'Oleskan alpukat di atas roti.'],
        ['title' => 'Langkah 5', 'body' => 'Tambahkan telur dan sajikan.'],
    ],
];
