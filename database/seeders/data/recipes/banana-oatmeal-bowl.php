<?php

return [
    'title' => 'Banana Oatmeal Bowl',
    'slug' => 'banana-oatmeal-bowl',
    'category' => 'Breakfast',
    'description' => 'Oatmeal hangat dengan pisang dan madu.',
    'servings' => 1,
    'cook_time_minutes' => 10,
    'image' => 'images/seed/recipes/banana-oatmeal-bowl.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Rolled oats', 'quantity' => 50, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Susu cair', 'quantity' => 200, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Pisang', 'quantity' => 1, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Madu', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Kayu manis bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'sejumput'],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Masukkan oats dan susu ke panci kecil.'],
        ['title' => 'Langkah 2', 'body' => 'Masak dengan api kecil sambil diaduk 4–6 menit hingga mengental.'],
        ['title' => 'Langkah 3', 'body' => 'Tuang oatmeal ke mangkuk.'],
        ['title' => 'Langkah 4', 'body' => 'Iris pisang dan tata di atas oatmeal.'],
        ['title' => 'Langkah 5', 'body' => 'Tambahkan madu dan kayu manis, lalu sajikan.'],
    ],
];
