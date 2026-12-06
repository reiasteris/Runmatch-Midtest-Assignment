# RunMatch

**Sistem rekomendasi sepatu lari berbasis web** yang dibangun dengan Laravel, MySQL, dan Bootstrap 5.
Proyek mata kuliah: *Tugas Pengganti UTS - Pembuatan Aplikasi Web Menggunakan Laravel*.

## Deskripsi
RunMatch membantu pelari memilih sepatu tanpa perlu membandingkan tabel spesifikasi secara manual.
User menyimpan satu atau lebih profil preferensi (tujuan, budget, bobot, heel drop, cushioning,
carbon plate, merek) dan menerima daftar sepatu yang diurutkan dengan skor kecocokan 0 sampai 100
beserta rincian yang menjelaskan skor tersebut. Administrator mengelola database sepatu
(49 sepatu diimpor dari `database/data/RunningShoesDataset.csv`).

## Fitur utama
- Registrasi, login, dan logout (autentikasi session Laravel, password di-hash, proteksi CSRF)
- Dua role: **user** dan **admin** (role middleware + policy)
- User: CRUD profil preferensi, generate rekomendasi, hasil berurutan dengan penjelasan skor,
  halaman detail sepatu, riwayat rekomendasi (lihat dan hapus)
- Admin: dashboard, CRUD sepatu dan merek, search / filter / pagination
- Antarmuka yang didesain ulang ("RunMatch Performance"): landing page, dashboard, form preferensi bertahap dengan bahasa sederhana,
  kartu sepatu dengan persentase kecocokan dan penjelasan sederhana untuk setiap hasil, sorting dan filter hasil,
  katalog sepatu publik dengan search, halaman detail sepatu yang menjelaskan setiap spesifikasi, dan area admin dengan tampilan baru
- Semua 49 sepatu hasil seed sudah dilengkapi gambar produk, link toko/resmi, dan deskripsi sejak awal (admin juga bisa menambah atau mengeditnya dengan live preview gambar; sepatu tanpa gambar menampilkan placeholder yang rapi)
- Validasi form pada setiap form create/update
- Riwayat rekomendasi menyimpan snapshot, sehingga perubahan data sepatu atau preferensi di kemudian hari tidak mengubah hasil lama

## Teknologi
PHP 8.2+, Laravel 12, MySQL / MariaDB (XAMPP), Eloquent ORM, Blade (dengan component yang dapat dipakai ulang), Bootstrap 5.3 (CDN) ditambah `public/css/runmatch.css`, font Inter (Google Fonts), PHPUnit.

## Cara menjalankan
Lihat [INSTALL.md](INSTALL.md) untuk panduan lengkap langkah demi langkah. Singkatnya:

```bash
composer create-project laravel/laravel:^12.0 runmatch
# salin file repository ini ke atas project baru, lalu:
cp .env.example .env          # ubah nilai DB_* sesuai MySQL XAMPP
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Akun demo (dibuat oleh seeder, hanya untuk penggunaan lokal):

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@runmatch.test  | password |
| User  | user@runmatch.test   | password |

## Database
`users` 1-N `preferences`; `users` 1-N `recommendations`; `preferences` 1-N `recommendations`;
`recommendations` 1-N `recommendation_items`; `shoes` 1-N `recommendation_items`; `brands` 1-N `shoes`.
Tabel `shoes` juga memiliki kolom opsional `image_url`, `product_url`, `official_url`, dan `description`.

## Algoritma rekomendasi
1. **Hard filter** menghapus sepatu sepenuhnya: budget maksimum (sepatu tanpa harga dikecualikan) dan merek yang dipilih.
2. Setiap sepatu yang tersisa diberi skor 0-1 pada setiap kriteria yang dipilih user. Kriteria "Any" dilewati.
3. Bobot dasar: tujuan 35, cushioning 20, bobot 15, heel drop 15, carbon plate 10, skor umum 5.
   Bobot dari kriteria yang aktif diskalakan ulang agar totalnya 100, sehingga skor akhir selalu 0-100.
4. Rentang (band): cushioning berdasarkan stack height (rendah < 38 mm, sedang 38-41,9, tinggi >= 42); bobot (ringan < 230 g,
   sedang 230-279,9, berat >= 280); heel drop (rendah <= 6 mm, sedang <= 8, tinggi > 8).
   Band yang tepat mendapat nilai penuh, band di sebelahnya mendapat setengah nilai.
5. Tujuan: kategori yang tepat = nilai penuh, kategori yang terkait = setengah nilai. Cushioning menggabungkan 60% band stack
   dan 40% profil kategori (Max Cushion = tinggi, Daily/Stability = sedang, Speed/Racing = rendah).
6. Spesifikasi yang kosong tidak pernah dihitung sebagai kecocokan. Hasil diurutkan berdasarkan skor (jika sama: skor dataset, lalu nama model).

## Group members
| Name | NIM | Class |
|------|-----|-------|
| ARKHAN ARKHADIRA | 10124705 | IF-5 |
