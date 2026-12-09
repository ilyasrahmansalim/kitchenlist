<?php

return [
    'title' => 'Strawberry Cheesecake',
    'slug' => 'strawberry-cheesecake',
    'category' => 'Dessert',
    'description' => 'Cheesecake dengan dasar biskuit dan topping stroberi.',
    'servings' => 8,
    'cook_time_minutes' => 60,
    'image' => 'images/seed/recipes/strawberry-cheesecake.jpg',
    'is_published' => true,

    'ingredients' => [
        ['ingredient' => 'Biskuit', 'quantity' => 150, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Mentega', 'quantity' => 60, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Cream cheese', 'quantity' => 300, 'unit' => 'gram', 'buy_quantity' => 2],
        ['ingredient' => 'Gula pasir', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Telur ayam', 'quantity' => 2, 'unit' => 'butir', 'buy_quantity' => 2],
        ['ingredient' => 'Yogurt plain', 'quantity' => 100, 'unit' => 'gram', 'buy_quantity' => 1],
        ['ingredient' => 'Ekstrak vanila', 'quantity' => 1, 'unit' => 'sdt', 'buy_quantity' => 1],
        ['ingredient' => 'Stroberi', 'quantity' => 150, 'unit' => 'gram', 'buy_quantity' => 1],
    ],

    'steps' => [
        ['title' => 'Langkah 1', 'body' => 'Panaskan oven hingga 160°C. Hancurkan biskuit dan campur dengan mentega leleh.'],
        ['title' => 'Langkah 2', 'body' => 'Tekan campuran biskuit ke dasar loyang kecil beralas kertas roti.'],
        ['title' => 'Langkah 3', 'body' => 'Kocok cream cheese dan gula dengan kecepatan rendah hingga lembut.'],
        ['title' => 'Langkah 4', 'body' => 'Masukkan telur satu per satu, lalu tambahkan yogurt dan vanila. Aduk sampai rata.'],
        ['title' => 'Langkah 5', 'body' => 'Tuang adonan ke atas dasar biskuit. Panggang sekitar 40–45 menit hingga bagian tengah masih sedikit bergoyang.'],
        ['title' => 'Langkah 6', 'body' => 'Dinginkan, simpan di kulkas minimal 4 jam, lalu beri stroberi sebelum disajikan.'],
    ],
];
