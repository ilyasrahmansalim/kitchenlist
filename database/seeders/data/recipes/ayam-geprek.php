<?php

return [
    'title' => 'Ayam Geprek',
    'slug' => 'ayam-geprek',
    'category' => 'Main Course',
    'description' => 'Ayam goreng tepung renyah dengan sambal bawang.',
    'servings' => 2,
    'cook_time_minutes' => 35,
    'image' => 'images/seed/recipes/ayam-geprek.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Dada ayam', 'quantity' => 250, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tepung bumbu', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Cabai rawit', 'quantity' => 8, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang putih', 'quantity' => 2, 'unit' => 'siung', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'sejumput'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1],
        ['ingredient' => 'Nasi putih', 'quantity' => 2, 'unit' => 'porsi', 'buy_quantity' => 2],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Potong ayam menjadi bagian lebih kecil dan bumbui ringan.'],
        ['title' => 'Langkah 2', 'body' => 'Siapkan tepung bumbu kering dan adonan basah sesuai petunjuk kemasan.'],
        ['title' => 'Langkah 3', 'body' => 'Baluri ayam dengan tepung, celupkan ke adonan basah, lalu baluri tepung kembali.'],
        ['title' => 'Langkah 4', 'body' => 'Goreng dengan api sedang hingga ayam matang dan keemasan.'],
        ['title' => 'Langkah 5', 'body' => 'Ulek cabai, bawang putih, dan garam. Tambahkan sedikit minyak panas dengan hati-hati.'],
        ['title' => 'Langkah 6', 'body' => 'Geprek ayam di atas sambal dan sajikan dengan nasi.'],
    ],
];
