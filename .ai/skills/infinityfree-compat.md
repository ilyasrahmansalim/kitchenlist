# Skill: Kompatibilitas InfinityFree

Hosting target: **InfinityFree** (shared hosting, tanpa SSH, FTP biasa).

## 1. Struktur di server

Seluruh proyek diunggah ke **`/htdocs/`** (isi `htdocs` = isi repo, termasuk `vendor/`):

```
/htdocs/
├── .htaccess          ← mengalihkan semua request ke public/
├── .env               ← dibuat MANUAL sekali (tidak ikut deploy)
├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
└── public/
    ├── .htaccess      ← front controller bawaan Laravel
    ├── index.php
    ├── css/ js/ images/
    └── uploads/       ← hasil upload pengguna/admin (tidak ikut deploy)
```

- Root `.htaccess` meneruskan semua URL ke `public/` dan menolak akses langsung ke file sensitif.
- `public/index.php` sudah disesuaikan: bila `vendor/` ada satu tingkat di atas `public/` (struktur ini), ia dipakai langsung.
- **Jangan** memindahkan `public/` ke luar atau mengubah struktur tanpa Ilyas.

## 2. Upload file / gambar

**Wajib** memakai `App\Support\PublicUploader`, bukan `store()`/`Storage`/`storage:link`.

```php
use App\Support\PublicUploader;

$request->validate([
    'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // KB
]);

$data['image'] = $request->hasFile('image')
    ? PublicUploader::store($request->file('image'), 'recipes')   // → "uploads/recipes/<uuid>.jpg"
    : null;

// Saat mengganti/menghapus:
PublicUploader::delete($old->image);   // hanya menghapus path yang diawali "uploads/"
```

Aturan:

- Hasil disimpan di `public/uploads/<folder>/` memakai `$file->move(public_path(...))`. Folder dibuat otomatis.
- Yang disimpan di database adalah **path relatif** (`uploads/recipes/xxx.jpg`). Tampilkan dengan `asset($path)` atau `$model->image_url`.
- Folder yang dipakai: `recipes`, `ingredients`, `avatars`.
- Selalu validasi `image` + `mimes` + `max`. `PublicUploader` juga membuat `public/uploads/.htaccess` yang menolak eksekusi file `.php`.
- `public/uploads/**` **tidak** ada di Git dan **tidak** ditimpa deploy. Gambar bawaan seed ada di `public/images/seed/` (ikut Git & deploy) dan tidak boleh dihapus lewat `PublicUploader::delete`.
- Kompres gambar sebelum upload; hosting punya batas ketat.

## 3. Path aset & URL

- CSS/JS/gambar: `asset('css/style.css')`, `asset('images/placeholder.svg')`. Jangan menulis `/public/...` atau domain manual.
- Link internal: `route('nama.route')` atau `url('/...')`.
- Bila `APP_URL` diawali `https://`, `AppServiceProvider` memaksa skema HTTPS agar tidak terjadi mixed content.

## 4. `.env` di server

Dibuat **manual sekali** lewat File Manager/FTP di `/htdocs/.env` (deploy otomatis tidak menyentuhnya):

```
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...           # php artisan key:generate --show (di lokal)
APP_URL=https://domain-kamu.epizy.example
DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com   # lihat panel "MySQL Databases"
DB_PORT=3306
DB_DATABASE=if0_XXXXXXXX_kitchen
DB_USERNAME=if0_XXXXXXXX
DB_PASSWORD=...
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAINTENANCE_TOKEN=<string acak ≥ 24 karakter>
SEED_ADMIN_PASSWORD=<password admin awal>
```

Pilih PHP **8.2 atau lebih baru** di panel hosting. Setelah mengubah `.env`, panggil route `config-clear` (bagian 5).

## 5. Route darurat bertoken (tanpa SSH)

Didefinisikan di blok `ILYAS` pada `routes/web.php`, dikerjakan `App\Http\Controllers\Shop\MaintenanceController`.

```
GET /_sys/config-clear/{token}      → php artisan config:clear
GET /_sys/view-clear/{token}        → php artisan view:clear
GET /_sys/cache-clear/{token}       → php artisan cache:clear
GET /_sys/route-clear/{token}       → php artisan route:clear
GET /_sys/optimize-clear/{token}    → php artisan optimize:clear
GET /_sys/migrate/{token}           → php artisan migrate --force
GET /_sys/seed-content/{token}      → db:seed IngredientSeeder + RecipeSeeder (data Zizah)
GET /_sys/seed-admin/{token}        → db:seed UserSeeder (akun admin; butuh SEED_ADMIN_PASSWORD)
```

- `{token}` = nilai `MAINTENANCE_TOKEN` di `.env`. Token kosong atau < 24 karakter → semua route ini **menolak (404)**.
- Dibandingkan dengan `hash_equals`, dibatasi `throttle:10,1`, respons `text/plain`.
- Jangan membagikan URL beserta token di chat umum / commit. Ganti token bila bocor.
- Kapan dipakai: setelah deploy yang mengubah config/`.env` (`config-clear`), tampilan Blade tampak lama (`view-clear`), ada migration baru (`migrate`).
- Jangan menjalankan `config:cache` / `route:cache` di server ini (risiko data basi karena tidak ada SSH untuk memperbaikinya).

## 6. Deploy otomatis (GitHub Actions)

File: `.github/workflows/deploy-infinityfree.yml` (memakai `SamKirkland/FTP-Deploy-Action`).

- Pemicu: `push` ke `main` (atau manual via *Run workflow*).
- Langkah: `composer install --no-dev --optimize-autoloader` → kirim via FTP ke `/htdocs/`.
- **Auto-retry:** unggah FTP dicoba hingga **5 kali** dengan jeda bertahap (20, 40, 60, 90 detik). Workflow gagal hanya bila kelimanya gagal.
- Hanya file yang berubah yang dikirim (state sync `.ftp-deploy-sync-state.json` di server). Jangan hapus file itu di server.
- Tidak ada penghapusan file di server dan `public/uploads/**` tidak disentuh.
- Secrets di GitHub (Settings → Secrets → Actions): `FTP_SERVER` (mis. `ftpupload.net`), `FTP_USERNAME`, `FTP_PASSWORD`.
- Protokol: **FTP biasa** (port 21), bukan SFTP/FTPS.

## 7. Batasan yang harus diingat

- Tidak ada SSH, tidak ada `queue:work`, jangan mengandalkan cron/scheduler. Tidak ada pengiriman email andalan (`MAIL_MAILER=log`).
- Batas sumber daya hosting ketat: hindari query berat, selalu `paginate()`, gunakan `with()` untuk eager loading, jangan memuat semua baris sekaligus.
- Jangan menulis ke `public/` selain `public/uploads/`.
- Log: `storage/logs/laravel.log`. Set `LOG_LEVEL=error` di produksi.

## 8. Troubleshooting cepat

| Gejala | Kemungkinan penyebab | Tindakan |
|---|---|---|
| Halaman putih / HTTP 500 | `.env` hilang, `APP_KEY` kosong, versi PHP lama | Cek `.env`, pilih PHP ≥ 8.2, lihat `storage/logs` |
| Perubahan `.env` tidak berlaku | Config tersimpan | `/_sys/config-clear/{token}` |
| Tampilan Blade tidak berubah | View cache | `/_sys/view-clear/{token}` |
| `Class ... not found` | `vendor/` belum lengkap di server | Jalankan ulang workflow deploy |
| CSS/gambar 404 | Path salah (`/public/...`) | Pakai `asset()` |
| Gambar upload tidak muncul | Path tersimpan salah | Harus `uploads/<folder>/<file>` dan file ada di `public/uploads` |
| Tabel tidak ada | Migration belum jalan | `/_sys/migrate/{token}` |
