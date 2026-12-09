<?php

return [
    'title' => 'Mango Sticky Rice',
    'slug' => 'mango-sticky-rice',
    'category' => 'Dessert',
    'description' => 'Ketan lembut dengan mangga matang dan saus santan.',
    'servings' => 3,
    'cook_time_minutes' => 40,
    'image' => 'images/seed/recipes/mango-sticky-rice.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Beras ketan', 'quantity' => 200, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Santan', 'quantity' => 250, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Gula pasir', 'quantity' => 3, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 0.25, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Mangga matang', 'quantity' => 1, 'unit' => 'buah', 'buy_quantity' => 1, 'note' => 'besar'],
        ['ingredient' => 'Daun pandan', 'quantity' => 1, 'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Wijen', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Cuci beras ketan dan rendam minimal 2 jam, lalu tiriskan.'],
        ['title' => 'Langkah 2', 'body' => 'Kukus ketan sekitar 20–25 menit hingga matang dan pulen.'],
        ['title' => 'Langkah 3', 'body' => 'Panaskan 200 ml santan bersama 2 sdm gula dan sedikit garam hingga hangat; jangan sampai pecah.'],
        ['title' => 'Langkah 4', 'body' => 'Tuang santan hangat ke ketan, aduk, lalu diamkan agar meresap.'],
        ['title' => 'Langkah 5', 'body' => 'Masak sisa santan dengan sisa gula dan pandan hingga sedikit mengental.'],
        ['title' => 'Langkah 6', 'body' => 'Sajikan ketan dengan irisan mangga, saus santan, dan wijen.'],
    ],
];
