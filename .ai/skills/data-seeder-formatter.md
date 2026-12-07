# Skill: Data Seeder Formatter (khusus Zizah)

Tugasmu: mengubah **teks resep mentah** menjadi **file data Laravel Seeder** yang siap dipakai. Kamu **tidak perlu menulis kode PHP** selain array data. Loader (`IngredientSeeder`, `RecipeSeeder`) sudah dibuat.

## 1. Wilayah kerja

Boleh diedit/dibuat:

- `database/seeders/data/ingredients.php` — master bahan + harga
- `database/seeders/data/recipes/<slug>.php` — **satu file per resep**
- `public/images/seed/<slug>.jpg` — foto resep (opsional)

Jangan sentuh model, migration, route, atau view.

## 2. Alur kerja

1. Tempel teks resep mentah ke Claude (template prompt di bagian 7).
2. Claude memecahnya menjadi: info resep, daftar bahan, langkah.
3. Setiap bahan baru ditambahkan ke `ingredients.php` (satu kali saja; cek dulu apakah sudah ada).
4. Claude membuat `recipes/<slug>.php`.
5. Jalankan:
   ```bash
   php artisan db:seed --class=IngredientSeeder
   php artisan db:seed --class=RecipeSeeder
   ```
6. Buka `/resep` dan `/resep/<slug>` untuk memeriksa hasilnya, lalu commit di branch `feat/zizah/<nama-resep>`.

Seeder bersifat **idempotent**: boleh dijalankan berulang di lokal (data diperbarui, tidak dobel).

## 3. Format `ingredients.php`

```php
<?php

return [
    // name WAJIB unik & persis sama dengan yang dirujuk di file resep
    ['name' => 'Bawang putih', 'category' => 'Bumbu Dapur', 'unit' => 'bungkus (100 g)', 'price' => 7000, 'stock' => 100],
    ['name' => 'Ayam kampung', 'category' => 'Daging & Unggas', 'unit' => 'ekor', 'price' => 85000, 'stock' => 30],
];
```

| Field | Aturan |
|---|---|
| `name` | Huruf kapital di awal, singular, tanpa takaran. Contoh `Bawang putih`, bukan `2 siung bawang putih` |
| `category` | Salah satu: `Daging & Unggas`, `Ikan & Seafood`, `Telur & Olahan`, `Sayur`, `Buah`, `Bumbu Dapur`, `Bahan Kering`, `Minyak & Saus`, `Lainnya` |
| `unit` | **Satuan JUAL** di toko: `ekor`, `butir`, `ikat`, `bungkus (100 g)`, `botol (500 ml)`. Bukan satuan resep |
| `price` | **Rupiah bulat per 1 `unit`**, tanpa titik/koma. `7000`, bukan `"Rp 7.000"` |
| `stock` | Bilangan bulat ≥ 0 (default saran 100) |
| `image` (opsional) | `images/seed/<nama>.jpg` |

Harga: pakai harga pasar yang kamu survei. Bila belum yakin, tulis estimasi dan beri komentar `// estimasi` di baris itu agar mudah dicek ulang.

## 4. Format `recipes/<slug>.php`

```php
<?php

return [
    'title' => 'Soto Lamongan',
    'slug' => 'soto-lamongan',                 // huruf kecil, pisah dengan tanda hubung, unik
    'category' => 'Berkuah',                    // Berkuah, Ayam, Daging, Ikan & Seafood, Sayur, Telur, Mi & Nasi, Camilan, Minuman
    'description' => 'Soto ayam berkuah kuning bening dengan koya gurih.',
    'servings' => 4,                            // jumlah porsi
    'cook_time_minutes' => 90,
    'image' => 'images/seed/soto-lamongan.jpg', // null bila belum ada foto
    'is_published' => true,

    'ingredients' => [
        // 'ingredient' = persis nama di ingredients.php
        // quantity + unit = takaran DI RESEP (untuk dibaca)
        // buy_quantity    = berapa "unit jual" yang harus dibeli (default 1)
        ['ingredient' => 'Ayam kampung', 'quantity' => 1,   'unit' => 'ekor',  'buy_quantity' => 1, 'note' => 'potong 4 bagian'],
        ['ingredient' => 'Bawang putih', 'quantity' => 6,   'unit' => 'siung', 'buy_quantity' => 1, 'note' => 'haluskan'],
    ],

    'steps' => [
        ['title' => 'Rebus ayam', 'body' => 'Rebus ayam bersama jahe hingga empuk.', 'duration_minutes' => 45],
        ['title' => 'Tumis bumbu', 'body' => 'Tumis bumbu halus hingga harum.', 'duration_minutes' => 10],
    ],
];
```

Aturan data:

- Urutan `ingredients` dan `steps` = urutan tampil. Satu bahan hanya sekali per resep.
- `quantity` angka (boleh desimal: `0.5`, `2.5`). Pecahan seperti "1/2" ditulis `0.5`.
- `unit` takaran: `gram`, `ml`, `siung`, `butir`, `batang`, `lembar`, `ruas`, `sdm`, `sdt`, `buah`, `secukupnya` (isi `quantity` dengan `1`).
- Bahan yang tidak dibeli (air, es) **tidak dimasukkan** sebagai bahan; sebut di langkah saja.
- `steps`: satu tindakan utama per langkah, kalimat singkat dan hangat; `body` wajib, `title` dan `duration_minutes` opsional. Maksimal ±12 langkah.
- Gunakan tanda petik tunggal PHP. Apostrof di dalam teks ditulis `\'`.

## 5. Aturan untuk Claude saat memformat

- **Jangan mengarang** takaran, waktu, atau harga. Bila teks mentah tidak menyebut, tanyakan ke Zizah atau tulis `// TODO: konfirmasi` dan jangan mengisi angka tebakan tanpa penanda.
- Normalisasi nama bahan agar sama di semua resep (mis. `bawang bombay` vs `bombay` → pilih satu).
- Periksa `ingredients.php` sebelum menambah bahan baru; jangan membuat duplikat.
- Hasil harus **valid PHP** (`php -l <file>`), array di-return, tidak ada kode lain.
- Jangan mengubah `IngredientSeeder.php`/`RecipeSeeder.php`; bila format data tidak cukup, laporkan ke Ilyas.
- Gunakan Bahasa Indonesia yang hangat dan mudah diikuti pemula; hindari superlatif dan jargon chef.

## 6. Checklist sebelum commit

- [ ] `php -l` lolos untuk semua file yang diubah.
- [ ] Setiap `'ingredient'` ada di `ingredients.php` (seeder akan berhenti dengan pesan jelas bila tidak ada).
- [ ] `slug` unik dan sesuai nama file.
- [ ] `price` dan `buy_quantity` masuk akal (cek total belanja resep wajar).
- [ ] Seeder dijalankan di lokal dan halaman resep tampil.
- [ ] Foto (bila ada) ≤ 500 KB, rasio ±4:3, disimpan di `public/images/seed/`.

## 7. Template prompt untuk Claude

```
Halo, saya Zizah. Ubah resep berikut menjadi file data seeder sesuai
.ai/skills/data-seeder-formatter.md.

- Buat database/seeders/data/recipes/<slug>.php
- Tambahkan bahan baru (jika ada) ke database/seeders/data/ingredients.php
- Beri komentar // estimasi pada harga yang kamu perkirakan
- Tanyakan padaku hal yang tidak ada di teks (takaran/waktu), jangan menebak

TEKS RESEP:
<tempel di sini>
```

Contoh lengkap yang sudah jadi: `database/seeders/data/recipes/soto-lamongan.php`.
