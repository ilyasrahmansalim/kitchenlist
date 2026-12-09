<?php

return [
    'title' => 'Strawberry Pancakes',
    'slug' => 'strawberry-pancakes',
    'category' => 'Breakfast',
    'description' => 'Pancake lembut dengan stroberi dan madu.',
    'servings' => 2,
    'cook_time_minutes' => 20,
    'image' => 'images/seed/recipes/strawberry-pancakes.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Tepung terigu', 'quantity' => 120, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 1, 'unit' => 'butir', 'buy_quantity' => 1],
        ['ingredient' => 'Susu cair', 'quantity' => 150, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Gula pasir', 'quantity' => 2, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Baking powder', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'sejumput'],
        ['ingredient' => 'Stroberi', 'quantity' => 6, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Madu', 'quantity' => 2, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Mentega', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Campur tepung, gula, baking powder, dan garam.'],
        ['title' => 'Langkah 2', 'body' => 'Masukkan telur dan susu, aduk hingga rata tanpa mengaduk berlebihan.'],
        ['title' => 'Langkah 3', 'body' => 'Panaskan teflon dengan sedikit mentega di api kecil-sedang.'],
        ['title' => 'Langkah 4', 'body' => 'Tuang adonan. Masak hingga muncul gelembung dan tepi mulai set.'],
        ['title' => 'Langkah 5', 'body' => 'Balik, masak sisi lainnya hingga matang.'],
        ['title' => 'Langkah 6', 'body' => 'Sajikan dengan stroberi iris dan madu.'],
    ],
];
