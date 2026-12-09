# Skill: Skema MySQL Kitchen List

Sumber kebenaran skema = folder `database/migrations/` (milik Ilyas). Dokumen ini menjelaskan alasan dan aturan pakainya.

## 1. Aturan umum

- Engine InnoDB, charset `utf8mb4`. `AppServiceProvider` memanggil `Schema::defaultStringLength(191)` agar aman di MariaDB hosting.
- Uang = **integer Rupiah** (`unsignedInteger`/`unsignedBigInteger`). Tidak memakai `decimal`/`float`.
- `role` dan `status` = `string` + konstanta model (hindari ENUM yang sulit diubah via migration).
- **Jangan edit migration yang sudah masuk `main`.** Perubahan = migration baru (`php artisan make:migration add_xxx_to_yyy_table`), dibuat Ilyas.
- Hapus data dengan sadar FK: lihat kolom "On delete".
- Tidak ada SSH di hosting: migration produksi dijalankan lewat route bertoken `/_sys/migrate/{token}` (lihat `infinityfree-compat.md`), atau impor SQL via phpMyAdmin.

## 2. Tabel

### 2.1 `users` (+ tabel bawaan `password_reset_tokens`, `sessions`)

| Kolom | Tipe MySQL (helper Laravel) | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK (`id()`) | |
| `name` | VARCHAR(100) | |
| `email` | VARCHAR(191) UNIQUE | |
| `google_id` | VARCHAR(255) NULL UNIQUE | ID akun Google, bila login melalui Google |
| `avatar` | VARCHAR(255) NULL | URL/path avatar dari Google |
| `email_verified_at` | TIMESTAMP NULL | |
| `password` | VARCHAR(191) | cast `hashed` |
| `role` | VARCHAR(10) DEFAULT `user`, INDEX | `admin` / `user` (`User::ROLE_*`). **Tidak fillable** |
| `phone` | VARCHAR(20) NULL | |
| `address` | TEXT NULL | alamat lengkap |
| `city` | VARCHAR(100) NULL | |
| `postal_code` | VARCHAR(10) NULL | |
| `remember_token` | VARCHAR(100) NULL | |
| `created_at`, `updated_at` | TIMESTAMP NULL | |

### 2.2 `ingredients` (master bahan)

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `name` | VARCHAR(120) UNIQUE | kunci rujukan dari seeder |
| `category` | VARCHAR(50) NULL, INDEX | mis. `Bumbu Dapur`, `Sayur`, `Daging & Unggas` |
| `unit` | VARCHAR(30) | **satuan jual**, mis. `ekor`, `ikat`, `bungkus (100 g)` |
| `price` | INT UNSIGNED | Rupiah **per 1 `unit`** |
| `stock` | INT UNSIGNED DEFAULT 0 | stok satuan jual |
| `image` | VARCHAR(255) NULL | path relatif (`uploads/...` atau `images/seed/...`) |
| `is_active` | TINYINT(1) DEFAULT 1, INDEX | nonaktif = tidak bisa dibeli |
| `created_at`, `updated_at` | | |

### 2.3 `recipes`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `user_id` | BIGINT UNSIGNED NULL FK→`users.id` | **On delete: SET NULL** (penulis/admin) |
| `title` | VARCHAR(150) | |
| `slug` | VARCHAR(170) UNIQUE | dipakai di URL `/resep/{slug}` |
| `category` | VARCHAR(50) NULL, INDEX | mis. `Berkuah`, `Ayam`, `Sayur` |
| `description` | TEXT NULL | |
| `image` | VARCHAR(255) NULL | path relatif |
| `servings` | TINYINT UNSIGNED DEFAULT 2 | porsi |
| `cook_time_minutes` | SMALLINT UNSIGNED NULL | |
| `steps` | JSON NULL | cast `array`; lihat 3.1 |
| `is_published` | TINYINT(1) DEFAULT 1, INDEX | |
| `created_at`, `updated_at` | | |

### 2.4 `recipe_ingredients` (takaran bahan per resep)

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `recipe_id` | FK→`recipes.id` | **On delete: CASCADE** |
| `ingredient_id` | FK→`ingredients.id` | **On delete: RESTRICT** (bahan yang dipakai resep tidak boleh terhapus diam-diam; Jiro cek dulu `recipeIngredients()->exists()`) |
| `quantity` | DECIMAL(8,2) | takaran untuk **tampilan** (mis. `0.50`, `3.00`) |
| `unit` | VARCHAR(30) | satuan takaran, mis. `gram`, `siung`, `sdt` |
| `buy_quantity` | SMALLINT UNSIGNED DEFAULT 1 | **berapa satuan jual** (`ingredients.unit`) yang masuk keranjang |
| `note` | VARCHAR(150) NULL | mis. "dirajang halus" |
| `sort_order` | SMALLINT UNSIGNED DEFAULT 0 | urutan tampil |
| — | UNIQUE(`recipe_id`,`ingredient_id`) | |

Tanpa `created_at/updated_at`.

> Mengapa ada `quantity` dan `buy_quantity`? Resep berkata "500 gram", tetapi toko menjual "bungkus 250 g". `quantity`+`unit` untuk dibaca pengguna; `buy_quantity` menjembatani ke keranjang tanpa konversi satuan yang rumit.

### 2.5 `carts`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `user_id` | FK→`users.id` | CASCADE |
| `ingredient_id` | FK→`ingredients.id` | CASCADE |
| `recipe_id` | FK→`recipes.id` NULL | SET NULL; resep asal terakhir yang menambahkan |
| `quantity` | SMALLINT UNSIGNED DEFAULT 1 | satuan jual |
| `created_at`, `updated_at` | | |
| — | UNIQUE(`user_id`,`ingredient_id`) | bahan yang sama digabung (increment), bukan baris ganda |

### 2.6 `orders`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `order_code` | VARCHAR(20) UNIQUE | format `KL-yymmdd-XXXXX` (`Order::generateCode()`) |
| `user_id` | FK→`users.id` NULL | SET NULL (riwayat tetap ada) |
| `recipient_name` | VARCHAR(100) | **snapshot** saat checkout |
| `phone` | VARCHAR(20) | snapshot |
| `shipping_address` | TEXT | snapshot |
| `city` | VARCHAR(100) | snapshot |
| `postal_code` | VARCHAR(10) NULL | snapshot |
| `notes` | TEXT NULL | catatan pembeli |
| `subtotal` | BIGINT UNSIGNED | |
| `shipping_fee` | INT UNSIGNED DEFAULT 0 | dari `config('kitchenlist.shipping_fee')` |
| `total` | BIGINT UNSIGNED | `subtotal + shipping_fee` |
| `status` | VARCHAR(20) DEFAULT `pending`, INDEX | `Order::STATUS_*` |
| `payment_method` | VARCHAR(30) DEFAULT `cod` | |
| `created_at`, `updated_at` | | |

Alur status: `pending → paid → processing → shipped → completed`; `cancelled` bisa dari `pending/paid/processing`.

### 2.7 `order_items`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `order_id` | FK→`orders.id` | CASCADE |
| `ingredient_id` | FK→`ingredients.id` NULL | SET NULL |
| `ingredient_name` | VARCHAR(120) | **snapshot** nama |
| `unit` | VARCHAR(30) | snapshot |
| `price` | INT UNSIGNED | snapshot harga satuan |
| `quantity` | SMALLINT UNSIGNED | |
| `subtotal` | BIGINT UNSIGNED | `price × quantity` |
| `created_at`, `updated_at` | | |

## 3. Aturan bisnis (acuan Ilyas, Jiro, Farhan)

1. **Menambah dari resep**: `quantity` cart = `recipe_ingredients.buy_quantity`; bila baris sudah ada → `quantity += buy_quantity` dan `recipe_id` diperbarui.
2. **Checkout** dalam satu `DB::transaction`: kunci bahan (`lockForUpdate`), cek `is_active` dan `stock`, buat `orders` + `order_items` dengan **snapshot** nama/harga/alamat, kurangi `stock`, kosongkan cart pengguna. Harga selalu dibaca ulang dari `ingredients` saat checkout, bukan dari browser.
3. **Pesanan dibatalkan** → kembalikan stok (Jiro lewat service milik Ilyas, jangan menghitung ulang sendiri).
4. Pengguna hanya boleh melihat pesanannya sendiri (`$order->user_id === auth()->id()`); admin lewat area `admin/`.
5. Resep tampil publik hanya bila `is_published = true` (`Recipe::published()`).

### 3.1 Format `recipes.steps` (JSON)

```json
[
  { "title": "Rebus ayam", "body": "Rebus ayam dengan jahe hingga empuk…", "duration_minutes": 45 },
  { "title": "Tumis bumbu", "body": "Tumis bumbu halus sampai harum.", "duration_minutes": 10 }
]
```

`title` opsional, `body` wajib, `duration_minutes` opsional. Urutan array = urutan langkah.

## 4. Relasi Eloquent yang tersedia

- `User`: `carts()`, `orders()`, `recipes()`, `isAdmin()`
- `Recipe`: `author()`, `ingredients()` (belongsToMany + pivot `quantity, unit, buy_quantity, note, sort_order`), `recipeIngredients()`, scope `published()`, accessor `image_url`
- `Ingredient`: `recipes()`, `recipeIngredients()`, `carts()`, scope `active()`, accessor `image_url`
- `Cart`: `user()`, `ingredient()`, `recipe()`, accessor `subtotal`
- `Order`: `user()`, `items()`, `Order::STATUSES`, `Order::generateCode()`, accessor `status_label`
- `OrderItem`: `order()`, `ingredient()`

Hindari N+1: `Recipe::with('ingredients')`, `Cart::with('ingredient')`, `Order::with('items')`.

## 5. Mengubah skema (hanya Ilyas)

1. Anggota menulis permintaan: tabel, kolom, tipe, alasan.
2. Ilyas membuat migration **baru**, memperbarui model (`$fillable`, `casts`), dokumen ini, dan tabel ringkas di `AGENTS.md`.
3. Merge ke `main` → deploy → jalankan `/_sys/migrate/{token}`.
