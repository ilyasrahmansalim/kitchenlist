<?php

return [
    'title' => 'Chocolate Lava Cake',
    'slug' => 'chocolate-lava-cake',
    'category' => 'Dessert',
    'description' => 'Kue cokelat dengan bagian tengah lembut meleleh.',
    'servings' => 2,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/chocolate-lava-cake.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Dark chocolate', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Mentega', 'quantity' => 60, 'unit' => 'gram', 'buy_quantity' => 1, 'note' => 'secukupnya untuk cetakan'],
        ['ingredient' => 'Telur ayam', 'quantity' => 2, 'unit' => 'butir', 'buy_quantity' => 2],
        ['ingredient' => 'Gula pasir', 'quantity' => 40, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tepung terigu', 'quantity' => 25, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Bubuk kakao', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Panaskan oven hingga 200°C. Olesi dua ramekin dengan mentega dan taburi sedikit kakao.'],
        ['title' => 'Langkah 2', 'body' => 'Lelehkan dark chocolate bersama mentega, lalu biarkan agak hangat.'],
        ['title' => 'Langkah 3', 'body' => 'Kocok telur dan gula hingga tercampur dan sedikit mengental.'],
        ['title' => 'Langkah 4', 'body' => 'Tuang cokelat leleh ke campuran telur, aduk perlahan, lalu masukkan tepung.'],
        ['title' => 'Langkah 5', 'body' => 'Bagi adonan ke cetakan dan panggang sekitar 8–10 menit; sesuaikan oven agar bagian tengah tetap lembut.'],
        ['title' => 'Langkah 6', 'body' => 'Diamkan 1 menit, keluarkan dari cetakan dengan hati-hati, lalu sajikan.'],
    ],
];
