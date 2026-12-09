<?php

return [
    'title' => 'Creamy Chicken Alfredo',
    'slug' => 'creamy-chicken-alfredo',
    'category' => 'Main Course',
    'description' => 'Pasta dengan saus krim, ayam, dan keju.',
    'servings' => 2,
    'cook_time_minutes' => 30,
    'image' => 'images/seed/recipes/creamy-chicken-alfredo.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Pasta', 'quantity' => 180, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Dada ayam', 'quantity' => 150, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Susu cair', 'quantity' => 200, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Keju parmesan', 'quantity' => 40, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Bawang putih', 'quantity' => 2, 'unit' => 'siung', 'buy_quantity' => 1],
        ['ingredient' => 'Mentega', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Merica bubuk', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'bumbui secukupnya'],
        ['ingredient' => 'Parsley', 'quantity' => 1, 'unit' => 'sdm', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Rebus pasta dalam air bergaram hingga al dente. Sisihkan sedikit air rebusan.'],
        ['title' => 'Langkah 2', 'body' => 'Potong dan bumbui ayam, lalu masak di wajan hingga matang. Sisihkan.'],
        ['title' => 'Langkah 3', 'body' => 'Lelehkan mentega dan tumis bawang putih hingga harum.'],
        ['title' => 'Langkah 4', 'body' => 'Tuang susu, masak dengan api kecil, lalu masukkan parmesan dan aduk hingga mengental.'],
        ['title' => 'Langkah 5', 'body' => 'Masukkan pasta dan ayam. Tambahkan sedikit air rebusan bila saus terlalu kental.'],
        ['title' => 'Langkah 6', 'body' => 'Aduk rata, taburi parsley, lalu sajikan.'],
    ],
];
