# Skill: Blade + Vanilla CSS + Alpine CDN (tanpa Node.js)

Dipakai untuk semua pekerjaan tampilan. Sumber desain: `DESIGN.md` (Cookpad), diadaptasi untuk Kitchen List.

## 1. Aturan keras

- **Dilarang:** `@vite`, Tailwind, Bootstrap build, React/Vue, Sass, PostCSS, `npm`, `package.json`.
- **CSS:** satu file global `public/css/style.css` (milik Nopal) + file per area `public/css/pages/{recipes,shop,admin,auth}.css`.
- **JS:** Alpine.js v3 via CDN (sudah ada di layout). JS tambahan = file biasa di `public/js/<area>/` atau `@push('scripts')`, tanpa bundler dan tanpa `import` dari npm.
- Aset selalu `{{ asset('css/pages/recipes.css') }}`. Tambahkan `?v={{ filemtime(public_path('...')) }}` untuk cache-busting.
- Halaman memakai `@extends('layouts.app')` dengan section `title` dan `content`; CSS/JS halaman lewat `@push('styles')` / `@push('scripts')`.
- Semua form: `@csrf`, `@method('PUT|PATCH|DELETE')` bila perlu. Keluaran memakai `{{ }}`.

## 2. Token desain (sudah ada di `:root` pada `style.css`)

| Token | Nilai | Pakai untuk |
|---|---|---|
| `--color-primary` | `#FF9933` | Tombol utama, merek, fokus ring. **Aksen, bukan pewarna seluruh halaman** |
| `--color-primary-hover` | `#F08A24` | Hover tombol utama (turunan, tidak ada di DESIGN.md) |
| `--color-primary-text` | `#B45309` | Teks/ikon oranye di atas putih (lolos kontras) |
| `--color-canvas` | `#FFFFFF` | Latar utama website |
| `--color-surface` | `#FFFFFF` | Kartu resep, form, navbar |
| `--color-cream-tint` | `#F7F7F5` | Area sorotan netral |
| `--color-warm-gray` | `#E6E6E3` | Pemisah, skeleton, tombol nonaktif |
| `--color-fg` | `#0F0F0F` | Teks utama |
| `--color-body` | `#4A4A4A` | Teks sekunder, ikon |
| `--color-accent-yellow` / `--color-pale-yellow` | `#E9B83F` / `#FAF5D7` | Badge, rating, sorotan |
| `--color-danger` / `--color-success` | `#B3261E` / `#2E7D32` | **Tambahan** untuk error/sukses (tidak ada di DESIGN.md) |
| `--radius` | `8px` | Semua tombol, kartu, input (tidak ada sudut tajam, tidak ada pil besar) |
| `--font-sans` | Noto Sans + system | Tanpa webfont berat |

Skala tipografi: body `16px/400`, judul kartu `16px/600`, tombol `16px/600`, judul seksi `22px/700`.
Spasi: `4, 8, 16, 24, 32, 48, 64` (`--space-xs … --space-section`).
Gerak: `150ms` (hover), `250ms` (kartu/gambar), `300ms` (modal); easing `cubic-bezier(0.4,0,0.2,1)`. Overshoot lembut **hanya** untuk tombol simpan. Hormati `prefers-reduced-motion` (sudah ditangani di `style.css`).

### Keputusan adaptasi dari DESIGN.md

1. **Kontras.** DESIGN.md mencatat teks putih di atas `#FF9933` hanya 2,13:1 (di bawah WCAG AA). Tombol utama **tetap mengikuti desain** (oranye + putih, 16px/600). Untuk teks oranye di atas putih (tombol outline, tautan) dipakai `--color-primary-text` (`#B45309`). Bila tim ingin tombol utama lolos AA, cukup ubah `--btn-primary-fg` menjadi `#0F0F0F` di `style.css` (kontras ±9:1).
2. **Bahasa.** Contoh suara di DESIGN.md berbahasa Jepang; Kitchen List memakai Bahasa Indonesia (lihat bagian 5).
3. **Kategori & ikon.** Kategori memakai emoji sebagai ikon ubin agar tidak butuh file gambar.
4. **Elemen khas Kitchen List** (tidak ada di Cookpad): checklist bahan, bilah ringkasan keranjang, tabel pesanan. Gayanya memakai token yang sama.
5. **Latar produk.** Gunakan kanvas putih dan permukaan sorotan netral; hero beranda boleh memakai bidang terakota dengan teks terang yang tetap memenuhi kontras, sambil mempertahankan ornamen visual lembut.

## 3. Komponen yang sudah tersedia (class di `style.css`)

`.container`, `.section`, `.section-title`, `.stack`, `.row`, `.grid-recipes`, `.card`, `.card-pad`, `.recipe-card` (`__media`, `__body`, `__title`, `__meta`), `.category-tile`, `.btn` + `.btn-primary|.btn-outline|.btn-text|.btn-disabled|.btn-block|.btn-sm`, `.search-input`, `.form-group`, `.input`, `.label`, `.field-error`, `.badge`, `.alert` (`-success|-error|-info`), `.table`, `.pagination`, `.check-item` (+ `.is-owned`), `.sticky-bar`, `.skeleton`, `.muted`, `.sr-only`, `[x-cloak]`.

Prinsip:

- Kartu resep = foto besar di atas, judul (16/600) + meta di bawah, dengan batas halus di atas kanvas putih. **Jangan menjejalkan elemen** ke kartu; foto adalah pahlawan.
- Ubin kategori ±64px, padding 16px, area sentuh besar.
- Satu tombol `.btn-primary` per area; sisanya `.btn-outline`/`.btn-text`.
- Responsif mobile-first. Breakpoint: `640px`, `1024px`. Pengguna utama memasak sambil memegang ponsel.
- Gambar: `<img loading="lazy" decoding="async" width="…" height="…" alt="…">` dan `object-fit: cover` (sudah di `.recipe-card__media`). Gunakan `$model->image_url`.
- Nama class baru: `area-komponen__elemen` (mis. `shop-cart__row`). Jangan mengubah class global tanpa izin Nopal.

## 4. Pola Alpine.js

- Selalu beri `x-cloak` pada elemen yang disembunyikan di awal.
- Tidak ada build step → tulis ekspresi sederhana; logika panjang taruh di fungsi pada `@push('scripts')` sebelum Alpine memulai (`document.addEventListener('alpine:init', …)`).
- Kirim data ke server dengan `window.KL.post(url, data)` (CSRF otomatis).
- Data awal dari server: `x-data='checklist(@json($payload))'`.

### Contoh checklist bahan (acuan Farhan)

```blade
@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('checklist', (recipe) => ({
    recipe,
    owned: [],          // id bahan yang SUDAH dimiliki (dicentang)
    busy: false,
    error: '',
    get missing() { return this.recipe.ingredients.filter(i => !this.owned.includes(i.id)); },
    get total() { return this.missing.reduce((s, i) => s + i.price * i.buy_quantity, 0); },
    rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); },
    async continue() {
      if (this.missing.length === 0) { window.location.href = this.recipe.cook_url; return; }
      this.busy = true; this.error = '';
      try {
        const res = await window.KL.post('{{ route('cart.from-recipe') }}', {
          recipe_id: this.recipe.id,
          missing_ingredient_ids: this.missing.map(i => i.id),
        });
        Alpine.store('cart').count = res.cart_count;
        window.location.href = res.next_url;
      } catch (e) { this.error = e.message; this.busy = false; }
    },
  }));
});
</script>
@endpush

<div x-data='checklist(@json($payload))'>
  <template x-for="item in recipe.ingredients" :key="item.id">
    <label class="check-item" :class="{ 'is-owned': owned.includes(item.id) }">
      <input type="checkbox" :value="item.id" x-model.number="owned">
      <span x-text="item.quantity + ' ' + item.unit + ' ' + item.name"></span>
    </label>
  </template>
  <div class="sticky-bar">
    <span>Perlu dibeli: <strong x-text="missing.length"></strong> bahan · <strong x-text="rupiah(total)"></strong></span>
    <button class="btn btn-primary" :disabled="busy" @click="continue()">Lanjut masak</button>
  </div>
  <p class="field-error" x-show="error" x-text="error" x-cloak></p>
</div>
```

## 5. Suara & teks antarmuka (Bahasa Indonesia)

- Hangat, jelas, setara dengan teman yang berbagi resep. Pakai "kamu". Kalimat pendek.
- Tombol: kata kerja singkat, mis. `Cari`, `Simpan`, `Tambah ke keranjang`, `Lanjut masak`, `Pesan sekarang`.
- Keadaan kosong menyemangati, tidak menyalahkan: *"Belum ada resep yang cocok. Coba kata kunci lain atau pilih kategori."*
- Error: satu kalimat tenang + solusinya. Tanpa "Maaf, maaf".
- Dilarang: nada chef-elit, jargon, superlatif (`terbaik`, `ultimate`, `pro`), tekanan/FOMO, tanda seru berlebihan.

## 6. Keadaan UI yang wajib dipikirkan

Kosong (hasil pencarian, keranjang, pesanan), memuat (skeleton `.skeleton` berukuran akhir agar tidak melompat), error field, error halaman, sukses (`.alert-success`), nonaktif (`.btn-disabled`).

## 7. Cek cepat sebelum selesai

- [ ] Tidak ada `@vite`/Tailwind/npm.
- [ ] Warna hanya dari token CSS (tidak ada hex baru di Blade).
- [ ] Latar halaman putih; hero beranda boleh memakai terakota dengan teks kontras; pertahankan ornamen halus.
- [ ] Teks utama `#0F0F0F`, tidak abu-abu pucat.
- [ ] Bisa dipakai di 375px; area sentuh ≥ 44px.
- [ ] Form punya `@csrf`, label terhubung ke input, pesan error tampil.
