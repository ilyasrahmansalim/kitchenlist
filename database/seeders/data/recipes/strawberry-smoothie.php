<?php

return [
    'title' => 'Strawberry Smoothie',
    'slug' => 'strawberry-smoothie',
    'category' => 'Drinks',
    'description' => 'Smoothie stroberi dan yogurt yang segar.',
    'servings' => 1,
    'cook_time_minutes' => 5,
    'image' => 'images/seed/recipes/strawberry-smoothie.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Stroberi', 'quantity' => 150, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Susu cair', 'quantity' => 100, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Yogurt plain', 'quantity' => 80, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Madu', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Cuci dan buang tangkai stroberi.'],
        ['title' => 'Langkah 2', 'body' => 'Masukkan stroberi, susu, yogurt, madu, dan es batu ke blender.'],
        ['title' => 'Langkah 3', 'body' => 'Blender hingga halus dan lembut.'],
        ['title' => 'Langkah 4', 'body' => 'Cicipi, lalu sesuaikan rasa manis dengan madu.'],
        ['title' => 'Langkah 5', 'body' => 'Tuang ke gelas dan sajikan segera.'],
    ],
];
