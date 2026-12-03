# SiKost — Sistem Informasi Pengelolaan Rumah Kos

## 1. Deskripsi

SiKost adalah aplikasi berbasis web yang dikembangkan menggunakan Laravel 13 untuk membantu pengelolaan rumah kos. Aplikasi ini dirancang untuk memudahkan admin dalam mengelola data kamar, penghuni, pembayaran, serta laporan pemasukan secara terstruktur dan efisien.

Dengan SiKost, proses administrasi rumah kos dapat dilakukan melalui satu sistem yang terintegrasi sehingga pengelolaan data menjadi lebih mudah, cepat, dan terorganisir.

## 2. Fitur Utama

- **Login dan Logout Admin:** Autentikasi untuk membatasi akses aplikasi agar hanya admin yang dapat mengelola sistem.
- **Dashboard:** Menampilkan ringkasan jumlah kamar, kamar tersedia, kamar terisi, jumlah penghuni, grafik pemasukan bulanan, dan lima transaksi terbaru.
- **Manajemen Kamar:** Menambah, melihat, mengubah, menghapus, dan mencari data kamar. Status kamar tersedia atau terisi diperbarui secara otomatis berdasarkan data penghuni.
- **Manajemen Penghuni:** Mengelola data penghuni, informasi pribadi, serta kamar yang ditempati.
- **Manajemen Pembayaran:** Mengelola transaksi pembayaran kos, jumlah pembayaran, tanggal, bulan, dan status pembayaran.
- **Pencarian dan Filter:** Mencari data kamar berdasarkan nomor kamar, penghuni berdasarkan nama, serta pembayaran berdasarkan nama penghuni dan status pembayaran.
- **Laporan:** Menampilkan laporan pembayaran berdasarkan bulan dan tahun, termasuk ringkasan pemasukan serta status pembayaran.
- **Export PDF:** Mengunduh laporan pembayaran dalam format PDF.
- **Edit Profil Admin:** Mengubah nama dan alamat email akun Admin.
- **Ganti Password Admin:** Mengubah password dengan melakukan verifikasi password lama dan konfirmasi password baru.
- **Pengaturan Aplikasi:** Menampilkan informasi akun Admin dan informasi aplikasi.

## 3. Teknologi yang Digunakan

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

## 4. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru
- Composer
- Git
- Web browser
- Visual Studio Code (opsional)

## 5. Cara Instalasi dan Menjalankan Aplikasi

### Langkah 1 — Clone Repository

Buka terminal atau PowerShell, kemudian jalankan:

```bash
git clone https://github.com/rasyidiamara6345-cloud/Sikost.git
```

### Langkah 2 — Masuk ke Folder Proyek

```bash
cd Sikost
```

### Langkah 3 — Install Dependencies

```bash
composer install
```

### Langkah 4 — Membuat File Environment

Salin file `.env.example` menjadi `.env`:

```powershell
copy .env.example .env
```

### Langkah 5 — Generate Application Key

```bash
php artisan key:generate
```

### Langkah 6 — Menyiapkan Database SQLite

Pastikan file database tersedia di:

```text
database/database.sqlite
```

Jika belum tersedia, buat file kosong tersebut melalui PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

Pastikan konfigurasi database pada `.env` menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

### Langkah 7 — Menjalankan Migrasi Database

```bash
php artisan migrate
```

Perintah ini akan membuat tabel-tabel yang diperlukan oleh aplikasi.

### Langkah 8 — Membuat Akun Admin

Setelah migrasi selesai, jalankan:

```bash
php artisan tinker
```

Kemudian masukkan kode berikut:

```php
\App\Models\User::create([
    'name' => 'Admin SiKost',
    'email' => 'admin@sikost.com',
    'password' => bcrypt('admin123'),
]);
```

Setelah akun berhasil dibuat, keluar dari Tinker:

```php
exit
```

### Langkah 9 — Menjalankan Aplikasi

```bash
php artisan serve
```

### Langkah 10 — Membuka Aplikasi

Buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000
```

## 6. Informasi Login Admin

Gunakan akun berikut untuk masuk ke aplikasi setelah akun Admin dibuat melalui langkah instalasi.

| Keterangan | Informasi |
|---|---|
| Email | admin@sikost.com |
| Password awal | admin123 |
| Hak Akses | Admin |

**Catatan keamanan:** Kredensial di atas merupakan akun awal untuk keperluan demonstrasi dan pengujian. Segera ganti password melalui menu Pengaturan setelah berhasil login.

## 7. Alur Kerja Penggunaan Aplikasi

### Langkah 1 — Login Admin

- Admin membuka aplikasi melalui browser.
- Sistem menampilkan halaman login.
- Admin memasukkan email dan password.
- Jika data login benar, sistem mengarahkan admin ke halaman Dashboard.
- Jika data login salah, sistem menampilkan pesan kesalahan.

### Langkah 2 — Melihat Dashboard

Setelah berhasil login, admin akan melihat halaman Dashboard yang berisi:

- Total seluruh kamar.
- Jumlah kamar yang tersedia.
- Jumlah kamar yang sudah terisi.
- Total penghuni.
- Grafik pemasukan bulanan.
- Lima transaksi pembayaran terbaru.

Informasi pada Dashboard diperbarui berdasarkan data yang tersimpan di database.

### Langkah 3 — Mengelola Data Kamar

Admin memilih menu **Data Kamar**.

Pada halaman ini admin dapat:

1. Melihat daftar kamar yang tersedia dan terisi.
2. Menambahkan kamar baru.
3. Mengisi nomor kamar, harga sewa, dan fasilitas kamar.
4. Mengubah informasi kamar jika terdapat perubahan.
5. Menghapus data kamar sesuai ketentuan sistem.
6. Mencari kamar berdasarkan nomor kamar.
7. Melihat status kamar yang diperbarui secara otomatis berdasarkan data penghuni.

Data kamar yang sudah disimpan akan digunakan ketika admin menambahkan penghuni. Jika kamar ditempati penghuni, statusnya berubah menjadi terisi. Jika tidak lagi ditempati, statusnya berubah menjadi tersedia.

### Langkah 4 — Mengelola Data Penghuni

Admin memilih menu **Data Penghuni**.

Langkah penggunaannya:

1. Admin membuka halaman Data Penghuni.
2. Admin memilih tombol Tambah Penghuni.
3. Admin mengisi nama, nomor telepon, email (jika ada), alamat, dan tanggal mulai menempati kos.
4. Admin memilih kamar yang masih tersedia.
5. Admin menyimpan data penghuni.
6. Sistem menghubungkan penghuni dengan kamar yang dipilih.
7. Status kamar berubah menjadi terisi.

Admin juga dapat mencari, melihat, mengubah, dan menghapus data penghuni sesuai ketentuan sistem. Penghuni yang memiliki riwayat pembayaran tidak dapat dihapus agar data transaksi tetap terjaga.

### Langkah 5 — Mengelola Pembayaran

Admin memilih menu **Pembayaran**.

Langkah penggunaannya:

1. Admin membuka halaman Pembayaran.
2. Admin memilih tombol Tambah Pembayaran.
3. Admin memilih nama penghuni.
4. Admin mengisi jumlah pembayaran.
5. Admin menentukan tanggal pembayaran.
6. Admin mengisi bulan pembayaran.
7. Admin menentukan status pembayaran, yaitu Lunas atau Belum Lunas.
8. Admin menyimpan transaksi.

Sistem menyimpan transaksi pembayaran dan menampilkannya pada daftar pembayaran.

Admin juga dapat mencari pembayaran berdasarkan nama penghuni serta memfilter transaksi berdasarkan status pembayaran.

### Langkah 6 — Melihat Laporan

Admin memilih menu **Laporan**.

Pada halaman ini admin dapat:

1. Melihat daftar transaksi pembayaran.
2. Memilih bulan untuk menampilkan laporan berdasarkan bulan tertentu.
3. Memilih tahun untuk menampilkan laporan berdasarkan tahun tertentu.
4. Melihat total pemasukan dari pembayaran yang berstatus lunas.
5. Melihat jumlah pembayaran lunas dan belum lunas.
6. Melihat ringkasan jumlah kamar dan penghuni.

### Langkah 7 — Mengunduh Laporan PDF

Jika admin ingin menyimpan laporan:

1. Admin membuka halaman Laporan.
2. Admin menentukan filter bulan dan tahun jika diperlukan.
3. Admin menekan tombol Export PDF.
4. Sistem memproses data laporan.
5. Sistem menghasilkan file PDF.
6. Admin dapat mengunduh dan membuka file laporan tersebut.

### Langkah 8 — Mengakses Pengaturan

Admin memilih menu **Pengaturan**.

Pada halaman ini admin dapat:

- Melihat informasi akun Admin.
- Mengubah nama Admin.
- Mengubah alamat email Admin.
- Mengganti password dengan memasukkan password lama.
- Memasukkan password baru dan konfirmasi password baru.
- Melihat informasi aplikasi.

### Langkah 9 — Logout

Setelah selesai menggunakan aplikasi, admin menekan tombol Logout. Sistem mengakhiri sesi login dan mengarahkan admin kembali ke halaman login.

## 8. Alur Proses Sistem

Secara umum, hubungan proses pengelolaan data pada SiKost adalah:

```text
          Login Admin
               |
               v
           Dashboard
               |
       +-------+-------+
       |       |       |
       v       v       v
  Data Kamar  Data    Pengaturan
             Penghuni    Admin
               |
               v
           Pembayaran
               |
               v
             Laporan
               |
               v
           Export PDF
               |
               v
             Logout
```

Data yang dimasukkan pada setiap proses disimpan dalam database SQLite dan digunakan untuk menampilkan informasi pada Dashboard maupun Laporan.

## 9. Pengembang

**Nama:** Rasyidi Amara

**Proyek:** Personal Project Laravel 13

**Aplikasi:** SiKost — Sistem Informasi Pengelolaan Rumah Kos Berbasis Web

**Repository:** https://github.com/rasyidiamara6345-cloud/Sikost

## 10. Lisensi

Proyek ini dikembangkan untuk keperluan pembelajaran dan tugas akademik.