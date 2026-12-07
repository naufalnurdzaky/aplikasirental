# PalRent - Aplikasi Rental Kendaraan

Aplikasi web pengelolaan dan pemesanan rental mobil berbasis **Laravel 10**. Dibuat untuk memenuhi Tugas Projek Akhir mata kuliah **Pemrograman Web 2 (22TIF0433)**, Program Studi S1 Teknik Informatika, Universitas Pamulang.

## Fitur Aplikasi

**Pelanggan (Publik):**

* Katalog kendaraan dengan filter kategori (MPV, SUV, City Car, Luxury), jenis transmisi, dan pencarian nama mobil.

* Form booking online dengan perhitungan otomatis total biaya berdasarkan lama sewa dan kode booking unik.

* Halaman Syarat & Ketentuan (`/terms`) untuk penyewa perorangan maupun perusahaan.

**Admin (Wajib Login):**

* **Data Kendaraan:** Tambah, edit, hapus unit mobil, atur harga sewa harian, tarif denda keterlambatan, dan status unit.

* **Pemesanan:** Lihat transaksi masuk, catat sewa langsung di tempat, atau batalkan pesanan.

* **Pengembalian & Denda:** Proses pengembalian mobil dengan hitung otomatis denda keterlambatan (`hari_terlambat x denda_per_hari`).

* **Laporan:** Rekap transaksi dan total pendapatan (sewa + denda) berdasarkan filter tanggal dan status, serta opsi cetak/simpan PDF.

## Stack Teknologi

* PHP 8.x & Laravel 10

* MySQL / MariaDB

* Blade Template & Tailwind CSS

## Cara Menjalankan di Lokal

1. Clone repository:

   ```
   git clone https://github.com/USERNAME/NAMA-REPO.git
   cd NAMA-REPO
   
   ```

2. Install dependensi:

   ```
   composer install
   
   ```

3. Buat file `.env` dari `.env.example` dan generate key:

   ```
   cp .env.example .env
   php artisan key:generate
   
   ```

4. Buat database baru di MySQL/phpMyAdmin bernama `rental_mobil`, lalu sesuaikan konfigurasi database di `.env`:

   ```
   DB_DATABASE=rental_mobil
   DB_USERNAME=root
   DB_PASSWORD=
   
   ```

5. Jalankan migrasi dan seeder (untuk membuat tabel sekaligus mengisi akun admin dan data awal mobil):

   ```
   php artisan migrate --seed
   
   ```

6. Jalankan server:

   ```
   php artisan serve
   
   ```

   Buka `http://127.0.0.1:8000` untuk halaman utama, atau `http://127.0.0.1:8000/login` untuk masuk ke panel admin.

## Akun Login

| Role | Halaman Login | Email | Password | 
| ----- | ----- | ----- | ----- | 
| **Admin** | `/login` | `admin@palrent.com` | `admin123` | 
| **Pelanggan** | `/` (Publik) | *Tanpa login* | \- | 

## Referensi & Catatan Pengembangan

* Menggunakan kerangka kerja Laravel 10 tanpa *template* CRUD siap pakai.

* Referensi struktur katalog dan halaman syarat & ketentuan mengacu pada situs layanan rental kendaraan Jennete Rent.

* Pemanfaatan AI (Google Gemini) digunakan sebagai alat bantu selama proses *debugging* dan penyusunan struktur kode.