# RunMatch - Panduan Instalasi (Windows + XAMPP)

## 0. Kebutuhan
- XAMPP dengan **PHP 8.2 atau lebih baru** (cek: buka terminal dan jalankan `C:\xampp\php\php.exe -v`).
  Jika versinya lebih lama, install XAMPP versi terbaru.
- **Composer** (https://getcomposer.org). Cek: `composer -V`.
- Koneksi internet (untuk download Composer, dan Bootstrap dimuat dari CDN).

## 1. Jalankan MySQL
Buka XAMPP Control Panel dan start **Apache** dan **MySQL**.
Buka http://localhost/phpmyadmin, klik **New**, lalu buat database bernama `runmatch`
dengan collation `utf8mb4_unicode_ci`.

## 2. Buat project Laravel
Buka terminal (misalnya di `C:\xampp\htdocs`) dan jalankan:

```
composer create-project laravel/laravel:^12.0 runmatch
cd runmatch
```

## 3. Salin file RunMatch ke project
Unzip `runmatch-source.zip`. Salin **semua isi folder `runmatch-source`** ke folder project `runmatch`
dan pilih **Replace the files in the destination** saat diminta.
Atau lewat terminal (sesuaikan path dengan lokasi unzip kamu):

```
xcopy /E /Y C:\path\to\runmatch-source\* C:\xampp\htdocs\runmatch\
```

File yang akan tertimpa: `routes/web.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
`database/seeders/DatabaseSeeder.php`, `resources/views/welcome.blade.php`, `README.md`.
Zip ini juga berisi folder `public/` (`public/css/runmatch.css`). Folder ini harus ikut disalin, jika tidak halaman akan tampil tanpa styling.

## 4. Konfigurasi database
Buka file `.env` di project dan atur (Laravel 12 secara default memakai SQLite, jadi langkah ini wajib):

```
APP_NAME=RunMatch
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=runmatch
DB_USERNAME=root
DB_PASSWORD=
```

(User MySQL default XAMPP adalah `root` dengan password kosong.)

## 5. Generate key, buat tabel, import data
```
php artisan key:generate
php artisan migrate:fresh --seed
```
Kamu akan melihat pesan `Imported 49 shoes.`

> Sudah punya database dari versi sebelumnya? Kamu tidak perlu `migrate:fresh`. Jalankan `php artisan migrate`:
> migration baru hanya menambahkan empat kolom kosong ke tabel `shoes` (link gambar, link toko, link resmi, deskripsi)
> dan mempertahankan semua data yang ada. Untuk membatalkannya: `php artisan migrate:rollback --step=1`.

## 6. Jalankan aplikasi
```
php artisan serve
```
Buka http://127.0.0.1:8000

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@runmatch.test  | password |
| User  | user@runmatch.test   | password |

## Troubleshooting
- `could not find driver` -> aktifkan `extension=pdo_mysql` di `C:\xampp\php\php.ini`.
- `SQLSTATE[HY000] [1049] Unknown database` -> buat database `runmatch` (langkah 1).
- `Access denied for user 'root'` -> cek `DB_USERNAME` / `DB_PASSWORD` di `.env`.
- `No application encryption key` -> jalankan `php artisan key:generate`.
- Style tidak muncul -> Bootstrap dimuat dari CDN, jadi kamu memerlukan koneksi internet.
- Sudah mengubah `.env` tapi tidak ada perubahan -> jalankan `php artisan config:clear`.
