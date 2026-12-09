<?php

return [
    'title' => 'Chicken Teriyaki Bowl',
    'slug' => 'chicken-teriyaki-bowl',
    'category' => 'Main Course',
    'description' => 'Ayam saus teriyaki manis gurih disajikan dengan nasi.',
    'servings' => 2,
    'cook_time_minutes' => 25,
    'image' => 'images/seed/recipes/chicken-teriyaki-bowl.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Dada ayam', 'quantity' => 200, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Nasi putih', 'quantity' => 2, 'unit' => 'porsi', 'buy_quantity' => 2],
        ['ingredient' => 'Bawang bombai', 'quantity' => 0.5, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Saus teriyaki', 'quantity' => 3, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Kecap asin', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Madu', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Gula pasir', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1, 'note' => 'pilih salah satu'],
        ['ingredient' => 'Minyak goreng', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Wijen', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Daun bawang', 'quantity' => 1, 'unit' => 'batang', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Potong ayam sekali suap dan iris bawang bombai.'],
        ['title' => 'Langkah 2', 'body' => 'Panaskan minyak, tumis bawang hingga layu.'],
        ['title' => 'Langkah 3', 'body' => 'Masukkan ayam dan masak hingga matang.'],
        ['title' => 'Langkah 4', 'body' => 'Tambahkan saus teriyaki, kecap asin, dan madu. Aduk rata.'],
        ['title' => 'Langkah 5', 'body' => 'Masak hingga saus sedikit mengental.'],
        ['title' => 'Langkah 6', 'body' => 'Sajikan di atas nasi dengan wijen dan daun bawang.'],
    ],
];
