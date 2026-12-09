<?php

return [
    'title' => 'Es Pisang Ijo',
    'slug' => 'es-pisang-ijo',
    'category' => 'Dessert',
    'description' => 'Pisang berbalut adonan hijau dengan saus santan manis.',
    'servings' => 4,
    'cook_time_minutes' => 45,
    'image' => 'images/seed/recipes/es-pisang-ijo.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Pisang raja', 'quantity' => 4, 'unit' => 'buah', 'buy_quantity' => 4],
        ['ingredient' => 'Tepung beras', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Tepung terigu', 'quantity' => 50, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Santan', 'quantity' => 300, 'unit' => 'ml', 'buy_quantity' => 1],
        ['ingredient' => 'Gula pasir', 'quantity' => 3, 'unit' => 'sdm', 'buy_quantity' => 1],
        ['ingredient' => 'Pasta pandan', 'quantity' => 0.5, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Garam', 'quantity' => 0.25, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Sirup merah', 'quantity' => 1, 'unit' => 'secukupnya', 'buy_quantity' => 1, 'note' => 'secukupnya; es batu tidak dimasukkan sebagai bahan belanja'],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Campur tepung beras, tepung terigu, 200 ml santan, gula, pasta pandan, dan garam hingga licin.'],
        ['title' => 'Langkah 2', 'body' => 'Masak adonan dengan api kecil sambil diaduk hingga kalis dan bisa dibentuk.'],
        ['title' => 'Langkah 3', 'body' => 'Kukus pisang 8–10 menit, lalu dinginkan dan kupas.'],
        ['title' => 'Langkah 4', 'body' => 'Bungkus setiap pisang dengan adonan hijau hingga tertutup, lalu kukus kembali 10 menit.'],
        ['title' => 'Langkah 5', 'body' => 'Masak sisa santan dengan sedikit garam dan 1 sdm tepung beras hingga menjadi saus kental; aduk terus.'],
        ['title' => 'Langkah 6', 'body' => 'Potong pisang ijo dan sajikan dengan saus santan, sirup, dan es batu.'],
    ],
];
