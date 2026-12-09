<?php

return [
    'title' => 'Salmon Rice Bowl',
    'slug' => 'salmon-rice-bowl',
    'category' => 'Healthy Food',
    'description' => 'Nasi dengan salmon, alpukat, dan edamame.',
    'servings' => 2,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/salmon-rice-bowl.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Fillet salmon', 'quantity' => 200, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Nasi putih', 'quantity' => 2, 'unit' => 'porsi', 'buy_quantity' => 2],
        ['ingredient' => 'Alpukat', 'quantity' => 0.5, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Edamame kupas', 'quantity' => 80, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Kecap asin', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Lemon', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'peras'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Wijen', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Keringkan salmon dengan tisu dapur, lalu bumbui ringan.'],
        ['title' => 'Langkah 2', 'body' => 'Panaskan minyak di wajan. Masak salmon hingga matang merata, balik sekali.'],
        ['title' => 'Langkah 3', 'body' => 'Rebus edamame hingga empuk, lalu tiriskan.'],
        ['title' => 'Langkah 4', 'body' => 'Siapkan nasi dalam dua mangkuk. Tambahkan edamame dan irisan alpukat.'],
        ['title' => 'Langkah 5', 'body' => 'Letakkan salmon di atas nasi, beri kecap asin dan air lemon.'],
        ['title' => 'Langkah 6', 'body' => 'Taburi wijen dan sajikan.'],
    ],
];
