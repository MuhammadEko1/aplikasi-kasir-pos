# Aplikasi Kasir (POS) Berbasis Web

Aplikasi Point of Sale (POS) berbasis web untuk mengelola data produk, stok barang, transaksi penjualan kasir, cetak struk, serta laporan penjualan harian. Dibangun menggunakan PHP 8.x, Laravel, MySQL/MariaDB, Bootstrap 5, dan JavaScript.

## Fitur Utama
- Autentikasi pengguna dengan pembagian hak akses (Admin dan Kasir)
- Dashboard ringkasan transaksi, pendapatan harian, dan stok produk
- Manajemen data kategori produk, data produk, dan pengguna (Admin)
- Halaman transaksi kasir (POS) dengan perhitungan otomatis dan cetak struk
- Laporan penjualan berdasarkan rentang tanggal beserta fitur cetak laporan

## Langkah Instalasi
1. Clone repositori ke komputer lokal:
   
   git clone https://github.com/MuhammadEko1/aplikasi-kasir-pos.git
   cd toko-mas-fuad
   
2. Install dependensi PHP menggunakan Composer:
   
   composer install
   
3. Salin file `.env.example` menjadi `.env`:
   
   cp .env.example .env
   
4. Buat database baru di MySQL (misalnya `db_toko_nusantara`), lalu sesuaikan pengaturan `DB_DATABASE`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` di dalam file `.env`.

5. Generate key aplikasi Laravel:
   
   php artisan key:generate
   
6. Jalankan migrasi dan seeder database:
   
   php artisan migrate --seed
   
7. Jalankan server pengembangan lokal:
   
   php artisan serve
   
   Akses aplikasi melalui browser pada alamat `http://127.0.0.1:8000`.

## Akun Login Demo
- **Admin:** Username `admin` | Password `admin123`
- **Kasir:** Username `kasir` | Password `kasir123`