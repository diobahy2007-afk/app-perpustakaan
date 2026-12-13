# Perpustakaan Digital Kampus

Aplikasi manajemen perpustakaan berbasis Laravel untuk mencatat buku, kategori, anggota, dan peminjaman. Dilengkapi REST API dan dashboard yang mengonsumsi API internalnya sendiri.

## Fitur

- Login dan logout dengan dua peran: admin dan petugas
- CRUD buku, kategori (khusus admin), dan anggota
- Peminjaman dan pengembalian buku dengan status berwarna
- Dashboard statistik dan laporan peminjaman (data dari REST API internal)
- REST API untuk books, members, loans, dan stats (lihat [API.md](API.md))
- Seeder dan Factory untuk data dummy bergaya Indonesia

## Teknologi

Laravel 12, PHP 8.2+, MariaDB, Blade.

## Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MariaDB atau MySQL
- Git

## Instalasi

1. Clone repository dan masuk ke foldernya:
   ```
   git clone https://github.com/diobahy2007-afk/app-perpustakaan.git
   cd app-perpustakaan
   ```
2. Install dependency:
   ```
   composer install
   ```
3. Salin file environment dan buat application key:
   ```
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database di MariaDB:
   ```
   sudo mariadb
   ```
   ```sql
   CREATE DATABASE db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'laravel'@'localhost' IDENTIFIED BY '<password>';
   GRANT ALL PRIVILEGES ON db_perpustakaan.* TO 'laravel'@'localhost';
   FLUSH PRIVILEGES;
   ```
5. Atur `.env`:
   ```
   DB_CONNECTION=mariadb
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_perpustakaan
   DB_USERNAME=laravel
   DB_PASSWORD=<password>

   APP_FAKER_LOCALE=id_ID
   INTERNAL_API_URL=http://127.0.0.1:8011
   ```
   `INTERNAL_API_URL` wajib ada. Variabel ini dipakai Dashboard dan Laporan untuk memanggil API internal.
6. Jalankan migrasi dan isi data awal:
   ```
   php artisan migrate --seed
   ```

## Menjalankan Aplikasi

Aplikasi membutuhkan **dua server** yang berjalan bersamaan. `php artisan serve` hanya memproses satu request pada satu waktu, sehingga panggilan dari aplikasi ke API miliknya sendiri di port yang sama akan macet (deadlock).

Terminal 1, untuk browser:
```
php artisan serve
```

Terminal 2, khusus panggilan API internal:
```
php artisan serve --port=8011
```

Buka `http://127.0.0.1:8000`. Kalau Dashboard menampilkan angka 0 dan Laporan kosong, server kedua belum menyala.

## Akun Demo

| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@pens.ac.id | password |
| Petugas | petugas1@pens.ac.id | password |

## Dokumentasi Lain

- [API.md](API.md): dokumentasi 11 endpoint REST API beserta contoh response
- [DEMO.md](DEMO.md): skenario demo aplikasi