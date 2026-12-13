# Skenario Demo - Perpustakaan Digital Kampus

Dokumen ini berisi urutan langkah demo aplikasi, dari login sampai demo API.

## Persiapan

1. Reset data demo:
   ```
   php artisan migrate:fresh --seed
   ```
2. Nyalakan dua server (dua terminal):
   ```
   php artisan serve
   php artisan serve --port=8011
   ```
3. Buka `http://127.0.0.1:8000/login`.
4. Buka Postman, collection `app-perpustakaan API` (base URL `http://127.0.0.1:8000/api`).

### Akun demo

| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@pens.ac.id | password |
| Petugas | petugas1@pens.ac.id | password |

## Skenario

| No | Fitur | Langkah | Hasil yang diharapkan |
|----|-------|---------|-----------------------|
| 1 | Login | Login sebagai admin. Coba juga password yang salah lebih dulu | Password salah menampilkan pesan error. Login benar masuk ke Dashboard, navbar menampilkan nama dan peran admin |
| 2 | Dashboard | Lihat tiga kartu statistik | Total buku 20, total anggota 15, peminjaman aktif sesuai data seeder. Angka berasal dari `GET /api/stats` |
| 3 | Tambah kategori | Menu Kategori, Tambah. Nama `Biografi`, deskripsi `Buku kisah hidup tokoh` | Muncul pesan sukses, kategori tampil di daftar |
| 4 | Tambah buku | Menu Buku, Tambah. Judul `Habibie dan Ainun`, penulis `B. J. Habibie`, kategori `Biografi`, isi kolom lain sesuai form | Muncul pesan sukses, buku tampil di daftar |
| 5 | Tambah anggota | Menu Anggota, Tambah. Isi nama, NIM, email, telepon, alamat | Muncul pesan sukses, anggota tampil di daftar |
| 6 | Peminjaman | Menu Peminjaman, Tambah. Pilih anggota baru dan buku `Habibie dan Ainun`, isi tanggal pinjam dan kembali | Transaksi tersimpan, status Dipinjam (badge kuning), petugas terisi otomatis dari akun login |
| 7 | Peminjaman aktif | Lihat daftar peminjaman | Transaksi baru berstatus Dipinjam dan punya tombol Kembalikan |
| 8 | Pengembalian | Klik Kembalikan pada transaksi tadi | Status menjadi Dikembalikan (badge hijau), tombol hilang. Halaman Detail menampilkan tanggal dikembalikan |
| 9 | Laporan | Menu Laporan | Tabel peminjaman tampil. Datanya dari `GET /api/loans` dan ada navigasi halaman |
| 10 | Dashboard (ulang) | Kembali ke Dashboard | Total buku 21 dan total anggota 16 |
| 11 | Hak akses | Logout, login sebagai petugas1. Buka `/categories` lewat URL | Menu Kategori tidak tampil dan akses langsung ditolak dengan halaman 403 |
| 12 | Ketahanan | Matikan server port 8011, lalu muat ulang Dashboard dan Laporan. Nyalakan lagi | Halaman tetap tampil (angka 0, tabel kosong), tidak ada error 500 |

## Demo API (Postman)

| No | Request | Hasil yang diharapkan |
|----|---------|-----------------------|
| 1 | `GET /api/stats` | 200, berisi `total_buku`, `total_anggota`, `peminjaman_aktif` |
| 2 | `GET /api/books?judul=Habibie` | 200, hanya buku yang judulnya cocok |
| 3 | `POST /api/books` dengan body `{}` | 422, berisi pesan validasi per field |
| 4 | `POST /api/loans` dengan body valid | 201, status `dipinjam` |
| 5 | `PUT /api/loans/{id}/kembalikan` | 200, status `dikembalikan` |
| 6 | `GET /api/books/99999` | 404 |

Seluruh endpoint beserta contoh response lengkap ada di [API.md](API.md).