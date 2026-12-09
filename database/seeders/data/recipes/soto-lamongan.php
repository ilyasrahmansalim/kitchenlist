<?php

// CONTOH resep siap pakai (harga bahan = estimasi, mohon dicek Zizah).

return [
    'title' => 'Soto Lamongan',
    'slug' => 'soto-lamongan',
    'category' => 'Berkuah',
    'description' => 'Soto ayam berkuah kuning bening dengan taburan koya gurih. Cocok untuk makan siang keluarga.',
    'servings' => 4,
    'cook_time_minutes' => 90,
    'image' => 'images/seed/recipes/soto-lamongan.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Ayam kampung',  'quantity' => 1,    'unit' => 'ekor',   'buy_quantity' => 1, 'note' => 'potong 4 bagian'],
        ['ingredient' => 'Bawang putih',  'quantity' => 6,    'unit' => 'siung',  'buy_quantity' => 1, 'note' => 'haluskan'],
        ['ingredient' => 'Bawang merah',  'quantity' => 8,    'unit' => 'siung',  'buy_quantity' => 1, 'note' => 'haluskan'],
        ['ingredient' => 'Kemiri',        'quantity' => 4,    'unit' => 'butir',  'buy_quantity' => 1, 'note' => 'sangrai, haluskan'],
        ['ingredient' => 'Jahe',          'quantity' => 3,    'unit' => 'ruas',   'buy_quantity' => 1, 'note' => 'memarkan, sebagian dihaluskan'],
        ['ingredient' => 'Kunyit',        'quantity' => 3,    'unit' => 'ruas',   'buy_quantity' => 1, 'note' => 'haluskan'],
        ['ingredient' => 'Serai',         'quantity' => 2,    'unit' => 'batang', 'buy_quantity' => 1, 'note' => 'memarkan'],
        ['ingredient' => 'Daun jeruk',    'quantity' => 4,    'unit' => 'lembar', 'buy_quantity' => 1],
        ['ingredient' => 'Garam',         'quantity' => 2,    'unit' => 'sdt',    'buy_quantity' => 1],
        ['ingredient' => 'Merica bubuk',  'quantity' => 1,    'unit' => 'sdt',    'buy_quantity' => 1],
        ['ingredient' => 'Minyak goreng', 'quantity' => 3,    'unit' => 'sdm',    'buy_quantity' => 1],
        ['ingredient' => 'Soun',          'quantity' => 50,   'unit' => 'gram',   'buy_quantity' => 1, 'note' => 'seduh air panas'],
        ['ingredient' => 'Kol',           'quantity' => 0.25, 'unit' => 'buah',   'buy_quantity' => 1, 'note' => 'iris tipis'],
        ['ingredient' => 'Telur ayam',    'quantity' => 4,    'unit' => 'butir',  'buy_quantity' => 4, 'note' => 'rebus, belah dua'],
        ['ingredient' => 'Seledri',       'quantity' => 2,    'unit' => 'batang', 'buy_quantity' => 1, 'note' => 'iris halus'],
        ['ingredient' => 'Bawang goreng', 'quantity' => 3,    'unit' => 'sdm',    'buy_quantity' => 1, 'note' => 'untuk taburan'],
        ['ingredient' => 'Jeruk nipis',   'quantity' => 2,    'unit' => 'buah',   'buy_quantity' => 2, 'note' => 'belah, untuk penyajian'],
        ['ingredient' => 'Kerupuk udang', 'quantity' => 50,   'unit' => 'gram',   'buy_quantity' => 1, 'note' => 'untuk koya'],
    ],

    'steps' => [
        ['title' => 'Rebus ayam', 'body' => 'Didihkan air secukupnya, masukkan ayam, jahe yang dimemarkan, dan sedikit garam. Rebus hingga ayam empuk.', 'duration_minutes' => 45],
        ['title' => 'Angkat dan suwir', 'body' => 'Angkat ayam, tiriskan, lalu goreng sebentar agar harum. Suwir dagingnya, saring kaldunya.', 'duration_minutes' => 15],
        ['title' => 'Haluskan bumbu', 'body' => 'Haluskan bawang putih, bawang merah, kemiri, kunyit, dan sedikit jahe.', 'duration_minutes' => 5],
        ['title' => 'Tumis bumbu', 'body' => 'Panaskan minyak, tumis bumbu halus bersama serai dan daun jeruk sampai harum.', 'duration_minutes' => 8],
        ['title' => 'Satukan dengan kaldu', 'body' => 'Masukkan tumisan ke dalam kaldu. Beri garam dan merica, masak dengan api kecil hingga bumbu meresap.', 'duration_minutes' => 15],
        ['title' => 'Buat koya', 'body' => 'Haluskan kerupuk udang bersama sedikit bawang putih goreng sampai menjadi bubuk kasar.', 'duration_minutes' => 3],
        ['title' => 'Susun dan sajikan', 'body' => 'Tata soun, kol, telur, dan suwiran ayam di mangkuk. Siram kuah panas, taburi koya, seledri, dan bawang goreng. Peras jeruk nipis sebelum disantap.', 'duration_minutes' => 5],
    ],
];
