# AGENTS.md — Kitchen List

> File ini dibaca otomatis oleh Claude (lewat `CLAUDE.md` yang meng-import file ini). Semua anggota tim memakai pendekatan **AI-Assisted**, jadi file ini adalah "kontrak" yang mencegah 5 orang saling menimpa pekerjaan.

---

## 0. PROTOKOL PERTAMA — kenali siapa yang sedang bicara

Saat percakapan dimulai, anggota tim biasanya memperkenalkan diri, misalnya: *"Halo, saya Farhan"*.

Claude **wajib**:

1. Mencocokkan nama dengan tabel di **bagian 4**. Nama dikenali tanpa memandang huruf besar/kecil.
2. Membalas singkat (1–2 kalimat): konfirmasi nama, peran, dan wilayah kerja. Contoh: *"Halo Farhan! Kamu pemegang tampilan resep & tutorial masak. Mau mulai dari mana?"*
3. Sepanjang sesi, **hanya membuat/mengubah file di wilayah orang tersebut** (kolom "Boleh diedit").
4. Jika permintaan menuntut perubahan di luar wilayahnya, Claude **berhenti sebelum mengedit**, lalu:
   - menyebut file yang perlu diubah dan siapa pemiliknya,
   - menawarkan solusi yang tetap berada di wilayah orang itu (mis. helper di folder sendiri),
   - atau menulis *pesan permintaan perubahan* singkat yang bisa dikirim ke pemilik file.
5. Jika pengguna **belum memperkenalkan diri** atau namanya tidak ada di tabel, Claude bertanya dulu: *"Kamu siapa di tim (Farhan, Ilyas, Jiro, Nopal, atau Zizah)?"* dan tidak mengedit file apa pun sebelum dijawab.
6. **Ilyas (Tech Lead)** boleh menyentuh semua file, tetapi tetap tidak menulis ulang pekerjaan anggota lain tanpa alasan yang jelas.

Sebelum mengerjakan tugas, baca juga skill yang relevan di `.ai/skills/` (lihat bagian 9).

---

## 1. Gambaran proyek

**Kitchen List** adalah platform resep masakan (mirip Cookpad) yang terhubung dengan belanja bahan.

Alur utama pengguna:

1. Pilih resep (mis. *Soto Lamongan*).
2. **Centang bahan yang sudah dimiliki** di rumah (checklist Alpine.js).
3. Bahan yang **tidak dicentang** otomatis masuk ke keranjang (`carts`).
4. Checkout → pesanan (`orders`, `order_items`) → admin memproses status.
5. Pengguna melihat **tutorial langkah memasak** secara bertahap.

Bahasa antarmuka: **Bahasa Indonesia**, nada hangat dan tidak menggurui (lihat `.ai/skills/blade-vanilla-css.md`). Desain mengacu pada `DESIGN.md` (Cookpad) yang sudah diadaptasi.

---

## 2. Tech stack & aturan teknis (WAJIB)

- **Laravel 12**, PHP 8.2+, **MySQL** (target hosting: **InfinityFree**, MariaDB/MySQL).
- **TANPA Node.js / NPM / Vite.** Dilarang: `@vite`, Tailwind, React, Vue, bundler apa pun, `package.json`.
- Frontend: **Blade + Vanilla CSS** (CSS Variables) di `public/css/` dan **Alpine.js v3 via CDN** (sudah dimuat di `layouts/app.blade.php`).
- Gambar yang di-upload disimpan di **`public/uploads/...`** memakai `App\Support\PublicUploader` (`$file->move(public_path(...))`). **Dilarang** `storage:link`, `Storage::disk('public')`, `$file->store()`.
- Path aset selalu lewat `asset('...')`, jangan hard-code domain.
- Tidak ada SSH di hosting: jangan mengandalkan `queue:work`, scheduler/cron, atau `artisan` manual di server. `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=file`, `CACHE_STORE=file`.
- Jangan jalankan `composer run dev` / `composer run setup` (script bawaan Laravel memanggil npm).
- Detail InfinityFree: `.ai/skills/infinityfree-compat.md`.

---

## 3. Skema database (7 tabel)

Detail kolom lengkap: `.ai/skills/laravel-mysql-schema.md`. Ringkasan:

| Tabel | Kolom kunci | Relasi |
|---|---|---|
| `users` | `name`, `email`(unique), `google_id`(nullable, unique), `avatar`(nullable), `password`, **`role`** (`admin`/`user`), `phone`, `address`, `city`, `postal_code` | hasMany `carts`, `orders`, `recipes` |
| `recipes` | `user_id`(null), `title`, **`slug`**(unique), `category`, `description`, `image`, `servings`, `cook_time_minutes`, **`steps`**(JSON), `is_published` | belongsToMany `ingredients` via `recipe_ingredients` |
| `ingredients` | `name`(unique), `category`, **`unit`** (satuan jual), **`price`** (Rupiah bulat per `unit`), `stock`, `image`, `is_active` | — |
| `recipe_ingredients` | `recipe_id`, `ingredient_id`, `quantity`+`unit` (takaran resep), **`buy_quantity`** (jumlah satuan jual yang dibeli), `note`, `sort_order` | pivot, unique(recipe, ingredient) |
| `carts` | `user_id`, `ingredient_id`, `recipe_id`(null), `quantity` | unique(user, ingredient) |
| `orders` | `order_code`(unique), `user_id`(null), snapshot penerima (`recipient_name`, `phone`, `shipping_address`, `city`, `postal_code`), `subtotal`, `shipping_fee`, `total`, **`status`**, `payment_method`, `notes` | hasMany `order_items` |
| `order_items` | `order_id`, `ingredient_id`(null), snapshot `ingredient_name`, `unit`, `price`, `quantity`, `subtotal` | belongsTo `orders` |

Aturan skema:

- Semua uang adalah **integer Rupiah** (tanpa desimal). Tampilkan dengan `@rupiah($angka)`.
- `status` pesanan dan `role` pengguna disimpan sebagai **string** + konstanta di model (`Order::STATUS_*`, `User::ROLE_*`), bukan ENUM.
- `users.role` **tidak boleh** ada di `$fillable`. Jangan pernah `User::create($request->all())`.
- **Skema dibekukan.** Jangan edit migration yang sudah di-merge ke `main`. Butuh kolom baru → minta Ilyas membuat migration baru.

---

## 4. Pembagian peran & batas wilayah

| Nama | Peran | Boleh diedit (hanya ini) |
|---|---|---|
| **Farhan** | Tampilan resep & tutorial masak interaktif: Beranda, Katalog, Detail Resep, Checklist Bahan (Alpine.js), Step Tutorial | `app/Http/Controllers/Recipe/**`, `resources/views/home.blade.php`, `resources/views/recipes/**`, `public/css/pages/recipes.css`, `public/js/recipes/**`, blok `FARHAN` di `routes/web.php` |
| **Ilyas** | **Tech Lead.** Jual-beli bahan: terima lemparan bahan dari checklist ke Cart, Checkout, Riwayat Pesanan; arsitektur inti; deployment | `app/Http/Controllers/Shop/**`, `resources/views/shop/**`, `public/css/pages/shop.css`, `app/Models/**`, `database/migrations/**`, `app/Services/**`, `app/Support/**`, `app/Providers/**`, `bootstrap/**`, `config/**`, `routes/web.php` (kerangka + blok `ILYAS`), `public/index.php`, `.htaccess`, `.github/**`, `composer.*`, `.env.example`, `database/seeders/DatabaseSeeder.php`, `UserSeeder.php`, `AGENTS.md`, `.ai/**` |
| **Jiro** | Dashboard Admin: CRUD Master Bahan; memasangkan bahan ke resep dan mengelola takaran resep (`quantity`, `unit`, `buy_quantity`, `note`, `sort_order`); manajemen status pesanan masuk. Menangani konfigurasi route admin, termasuk route CRUD resep yang menuju controller Zizah. | `app/Http/Controllers/Admin/IngredientController.php`, `app/Http/Controllers/Admin/RecipeIngredientController.php`, `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/OrderController.php`; `app/Http/Requests/Admin/Ingredient/**`, `app/Http/Requests/Admin/RecipeIngredient/**`, `app/Http/Requests/Admin/Order/**`; `resources/views/admin/ingredients/**`, `resources/views/admin/recipe-ingredients/**`, `resources/views/admin/orders/**`, `resources/views/admin/dashboard.blade.php`, `resources/views/layouts/admin.blade.php`; `public/css/pages/admin.css`; blok `JIRO` di `routes/web.php` |
| **Nopal** | Autentikasi: Login, Register, Logout, Profil/Alamat user, middleware role `admin`/`user`; **layout global**, navbar, footer | `app/Http/Controllers/Auth/**`, `app/Http/Requests/Auth/**`, `app/Http/Middleware/RoleMiddleware.php`, `resources/views/auth/**`, `resources/views/profile/**`, `resources/views/layouts/app.blade.php`, `resources/views/partials/**`, `public/css/style.css`, `public/css/pages/auth.css`, blok `NOPAL` di `routes/web.php` |
| **Zizah** | Membuat fitur dashboard admin untuk memasukkan dan mengelola data inti resep: judul, kategori, deskripsi, foto, porsi, waktu memasak, langkah, dan status publikasi. Tidak mengelola bahan resep maupun relasinya. Tetap menyediakan konten dalam bentuk **Seeder siap pakai**. | `app/Http/Controllers/Admin/RecipeController.php`, `app/Http/Requests/Admin/Recipe/**`, `resources/views/admin/recipes/**`, `public/css/pages/admin-recipes.css`, `public/js/admin/recipes/**`; `database/seeders/data/**` (`ingredients.php`, `recipes/*.php`), `public/images/seed/**`. Loader (`IngredientSeeder`, `RecipeSeeder`) hanya diubah bila berkoordinasi dengan Ilyas |

### Aturan lintas wilayah

- **Model & migration = milik Ilyas.** Butuh scope/accessor baru? Minta Ilyas, atau taruh logika query di folder sendiri (mis. `app/Http/Controllers/Recipe/`), jangan edit file model.
- **`routes/web.php`**: edit **hanya blok milikmu** (dibatasi banner `=== NAMA ===`). Jangan memindahkan, memformat ulang, atau mengubah `use` di bagian atas.
- **CSS**: `style.css` (token & komponen global) milik Nopal. Gaya khusus halaman ditulis di `public/css/pages/<area>.css` milik masing-masing dan dimuat lewat `@push('styles')`. Jangan menambah `<style>` besar di Blade.
- **Satu orang = satu wilayah view yang tidak tumpang tindih.** Zizah mengelola `resources/views/admin/recipes/**`; Jiro mengelola `resources/views/admin/ingredients/**`, `resources/views/admin/recipe-ingredients/**`, `resources/views/admin/orders/**`, `resources/views/admin/dashboard.blade.php`, dan `resources/views/layouts/admin.blade.php`. Jangan mengubah view milik anggota lain.
- **Fitur admin resep dibagi jelas:** Zizah mengelola data inti resep di `RecipeController` dan view resep; Jiro mengelola katalog bahan serta relasi/takaran bahan pada resep melalui `RecipeIngredientController`. Route admin tetap dikelola Jiro di blok `JIRO` dan harus diarahkan ke controller pemilik fiturnya.
- File stub `*Controller` memakai `use Stubs;` dan mengembalikan halaman "Belum dikerjakan". Hapus `use Stubs;` dan stub-nya saat kamu mengimplementasikan controller itu.

---

## 5. Kontrak antar-anggota (agar bisa kerja paralel)

### 5.1 Checklist bahan → Cart (Farhan → Ilyas)

Frontend (Farhan) mengirim bahan yang **tidak dicentang** (belum dimiliki):

```
POST /keranjang/dari-resep        (nama route: cart.from-recipe, middleware: auth)
Body JSON : { "recipe_id": 12, "missing_ingredient_ids": [3, 7, 9] }
Respons   : { "ok": true, "cart_count": 5, "next_url": "/keranjang?return_recipe_id=12" }
```

- Backend (Ilyas) memvalidasi bahan benar-benar milik resep, memakai `recipe_ingredients.buy_quantity` sebagai `quantity`, dan menggabungkan ke baris cart yang sudah ada (increment).
- Guest mendapat HTTP 401 → helper JS mengarahkan ke halaman login otomatis.
- Jika bahan belum lengkap, frontend menawarkan pilihan **Beli sekarang** atau **Nanti saja**.
- **Beli sekarang** memanggil endpoint; setelah sukses frontend membuka `next_url` (keranjang). `return_recipe_id` menjaga tujuan tutorial bila pengguna menyelesaikan checkout simulasi.
- **Nanti saja** langsung membuka halaman tutorial tanpa memanggil endpoint.
- Jika semua bahan dicentang (tidak ada yang kurang), frontend langsung membuka halaman tutorial tanpa memanggil endpoint atau menampilkan pilihan belanja.

### 5.2 Helper global di `layouts/app.blade.php` (Nopal memelihara)

- `window.KL.post(url, data, method = 'POST')` → kirim JSON + CSRF, mengembalikan JSON, melempar `Error` bila gagal.
- `Alpine.store('cart').count` → jumlah item keranjang untuk badge navbar; perbarui setelah menambah item.
- Stack Blade: `@yield('title')`, `@yield('content')`, `@stack('styles')`, `@stack('scripts')`.

### 5.3 Konvensi bersama

- Gambar model: `$recipe->image_url`, `$ingredient->image_url` (otomatis placeholder bila kosong). Seed memakai `images/seed/...`, upload memakai `uploads/...`.
- Format uang: `@rupiah($n)` di Blade.
- Langkah masak: `$recipe->steps` adalah array berisi `['title', 'body', 'duration_minutes']`.
- Pagination: `->paginate(12)` lalu `{{ $items->links() }}` (view sudah diatur memakai CSS murni).
- Nama route yang dipakai bersama: `home`, `recipes.index`, `recipes.show`, `recipes.cook`, `cart.index`, `checkout.create`, `orders.index`, `login`, `register`, `logout`, `profile.edit`, `admin.dashboard`. **Jangan ganti nama route** tanpa memberi tahu semua orang.
- Pesanan: status resmi ada di `Order::STATUSES` (`pending`, `paid`, `processing`, `shipped`, `completed`, `cancelled`).

---

## 6. Alur Git (anti-konflik)

- Branch dari `main`: `feat/<nama>/<fitur>` (contoh `feat/farhan/checklist-bahan`).
- Commit kecil dan sering; satu PR = satu fitur dalam satu wilayah.
- **Push ke `main` otomatis men-deploy ke InfinityFree.** Hanya Ilyas yang merge ke `main`.
- Sebelum PR: `git pull --rebase origin main`, jalankan `php artisan route:list` dan buka halaman yang kamu ubah.
- Jangan commit `.env`, `vendor/`, isi `public/uploads/`.
- Jika Claude menyarankan menyentuh file di luar wilayahmu, **tolak** dan ikuti protokol bagian 0.

---

## 7. Setup & sinkronisasi versi Laravel (`composer.lock`)

### Ilyas (sekali saja, di awal)

```bash
composer create-project laravel/laravel kitchen-list "^12.0"
cd kitchen-list

# Samakan platform dengan target hosting agar lock bisa dipakai di PHP 8.2
composer config platform.php 8.2.0
composer update                      # menghasilkan composer.lock asli yang konsisten

# Timpa dengan isi starter ini (AGENTS.md, .ai/, app/, routes/, dst.), lalu bersihkan sisa Node:
rm -rf package.json vite.config.js resources/js resources/css database/database.sqlite

git init && git add -A
git commit -m "chore: inisiasi proyek Kitchen List"
git remote add origin <URL-REPO> && git push -u origin main   # composer.json + composer.lock IKUT ter-commit
```

`composer.lock` **harus di-commit** (jangan masuk `.gitignore`).

### Empat anggota lain

```bash
git clone <URL-REPO> && cd kitchen-list
composer install                      # versi Laravel identik dengan lock
cp .env.example .env
php artisan key:generate
# buat database MySQL lokal "kitchen_list", isi DB_* di .env, lalu:
php artisan migrate --seed
php artisan serve
```

Akun lokal setelah seed: `admin@kitchenlist.test` dan `user@kitchenlist.test`, password `password`.
Login belum ada sampai Nopal selesai; selama `APP_ENV=local`, buka `/dev/login/{id}` (id user) untuk masuk cepat.

Tambah/ubah dependensi **hanya oleh Ilyas** (`composer require ...` + commit `composer.lock`).

---

## 8. Definisi "selesai" untuk setiap tugas

- Tidak ada `@vite`, Tailwind, atau referensi npm.
- Halaman responsif (cek lebar ±375px dan ±1280px) dan memakai token CSS dari `style.css`.
- Semua form memakai `@csrf`; input divalidasi di server; keluaran Blade memakai `{{ }}` (bukan `{!! !!}` kecuali disengaja).
- `php artisan route:list` berjalan tanpa error.
- Tidak ada perubahan di luar wilayah pemilik.

---

## 9. Indeks skill (baca sesuai tugas)

| Tugas | Baca |
|---|---|
| Membuat Blade, CSS, Alpine, teks antarmuka | `.ai/skills/blade-vanilla-css.md` |
| Migration, model, query, relasi, aturan bisnis cart/order | `.ai/skills/laravel-mysql-schema.md` |
| Upload gambar, path aset, `.htaccess`, deploy, clear cache di hosting | `.ai/skills/infinityfree-compat.md` |
| Mengubah teks resep mentah menjadi Seeder (khusus Zizah) | `.ai/skills/data-seeder-formatter.md` |

Desain sumber: `DESIGN.md` (Cookpad). Keputusan adaptasi untuk Kitchen List ada di skill `blade-vanilla-css.md`.
