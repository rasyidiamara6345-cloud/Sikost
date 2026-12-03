# SiKost — Sistem Informasi Pengelolaan Rumah Kos

## Deskripsi
SiKost adalah aplikasi berbasis web yang dikembangkan menggunakan Laravel 13 untuk membantu pengelolaan rumah kos. Aplikasi ini memudahkan admin dalam mengelola data kamar, penghuni, pembayaran, serta laporan pemasukan.

## Fitur Utama
- **Login Admin:** Autentikasi untuk membatasi akses aplikasi.
- **Dashboard:** Menampilkan ringkasan data kamar, penghuni, pembayaran, dan grafik pemasukan bulanan.
- **Manajemen Kamar:** Menambah, melihat, mengubah, dan menghapus data kamar.
- **Manajemen Penghuni:** Mengelola data penghuni dan kamar yang ditempati.
- **Manajemen Pembayaran:** Mengelola pembayaran kos, status lunas, dan belum lunas.
- **Pencarian dan Filter:** Mencari data kamar, penghuni, dan pembayaran.
- **Laporan:** Menampilkan laporan pembayaran berdasarkan bulan dan tahun.
- **Export PDF:** Mengunduh laporan pembayaran dalam format PDF.

## Teknologi yang Digunakan
- Laravel 13
- PHP 8.5
- SQLite
- Blade Template
- HTML dan CSS
- JavaScript
- Chart.js
- DomPDF
- Composer
- Git dan GitHub

## Persyaratan Sistem
- PHP 8.2 atau lebih baru
- Composer
- Git
- Web browser

## Cara Instalasi dan Menjalankan

1. Clone repository:

   ```bash
   git clone https://github.com/rasyidiamara6345-cloud/Sikost.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd Sikost
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Buat file environment:

   ```bash
   copy .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Pastikan file database SQLite tersedia di `database/database.sqlite`. Jika belum ada, buat file tersebut.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

9. Buka browser dan akses:

   ```text
   http://127.0.0.1:8000
   ```

## Pengembang
**Nama:** Rasyidi Amara

**Proyek:** Personal Project Laravel 13

**Aplikasi:** SiKost — Sistem Informasi Pengelolaan Rumah Kos Berbasis Web

## Lisensi
Proyek ini dikembangkan untuk keperluan pembelajaran dan tugas akademik.
