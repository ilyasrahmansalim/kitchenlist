# Kitchen List

Kitchen List adalah platform resep masakan yang membantu pengguna menyiapkan bahan dan berbelanja dalam satu alur. Pengguna dapat memilih resep, menandai bahan yang sudah tersedia di rumah, lalu memasukkan bahan yang belum tersedia ke keranjang.

## Fitur

- Menjelajahi resep dan melihat detail bahan serta langkah memasak.
- Mengikuti tutorial memasak secara bertahap.
- Menambahkan bahan yang belum dimiliki ke keranjang belanja.
- Checkout dan melihat riwayat pesanan.
- Mengelola resep, bahan, dan pesanan melalui dashboard admin.

## Teknologi

- Laravel 12 dan PHP 8.2+
- MySQL atau MariaDB
- Blade dan CSS murni
- Alpine.js 3 melalui CDN

Antarmuka menggunakan Bahasa Indonesia dan dirancang agar nyaman digunakan di perangkat mobile maupun desktop. Proyek ini tidak menggunakan Node.js, npm, Vite, atau bundler frontend.

## Menjalankan secara lokal

Pastikan PHP 8.2+, Composer, dan MySQL/MariaDB tersedia.

1. Pasang dependensi PHP:

   ```bash
   composer install
   ```

2. Siapkan konfigurasi aplikasi:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   Pada macOS/Linux, gunakan `cp .env.example .env` sebagai pengganti perintah `copy`.

3. Buat database MySQL bernama `kitchen_list`, lalu sesuaikan `DB_*` di `.env` dengan konfigurasi lokal.

4. Jalankan migrasi dan data awal:

   ```bash
   php artisan migrate --seed
   ```

5. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

Buka alamat yang ditampilkan Artisan, biasanya `http://localhost:8000`.

Seeder menyediakan akun lokal berikut:

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@kitchenlist.test` | `password` |
| Pengguna | `user@kitchenlist.test` | `password` |

## Pengembangan

Panduan struktur proyek, pembagian area kerja, dan konvensi pengembangan tim tersedia di [AGENTS.md](AGENTS.md). Konfigurasi lokal seperti kredensial database disimpan di `.env` dan tidak boleh dimasukkan ke Git.
