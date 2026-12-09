<?php

return [
    'title' => 'Quinoa Veggie Bowl',
    'slug' => 'quinoa-veggie-bowl',
    'category' => 'Healthy Food',
    'description' => 'Mangkuk quinoa dengan sayuran warna-warni.',
    'servings' => 2,
    'cook_time_minutes' => 20,
    'image' => 'images/seed/recipes/quinoa-veggie-bowl.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Quinoa', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Brokoli', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Wortel', 'quantity' => 1, 'unit' => 'buah', 'buy_quantity' => 1],
        ['ingredient' => 'Jagung pipil', 'quantity' => 60, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Minyak zaitun', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Lemon', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1, 'note' => 'peras'],
        ['ingredient' => 'Garam', 'quantity' => 0.25, 'unit' => 'sdt', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Bilas quinoa di bawah air mengalir.'],
        ['title' => 'Langkah 2', 'body' => 'Masukkan quinoa dan air ke panci. Didihkan, kecilkan api, tutup, lalu masak sekitar 15 menit hingga air terserap.'],
        ['title' => 'Langkah 3', 'body' => 'Potong brokoli dan wortel. Kukus atau rebus hingga matang tetapi masih sedikit renyah.'],
        ['title' => 'Langkah 4', 'body' => 'Rebus jagung pipil hingga matang.'],
        ['title' => 'Langkah 5', 'body' => 'Susun quinoa dan sayuran dalam mangkuk.'],
        ['title' => 'Langkah 6', 'body' => 'Tambahkan minyak zaitun, air lemon, dan garam, lalu sajikan.'],
    ],
];
