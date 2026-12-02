# TokoKita — Sistem Kasir & Manajemen Inventaris Toko

Aplikasi web berbasis **Laravel** dan **Bootstrap 5** untuk mengelola operasional kasir harian, mulai dari pencatatan kategori barang, manajemen stok produk, pendataan pelanggan, hingga transaksi pesanan dengan pembaruan stok otomatis.

## Fitur Utama
- **Autentikasi Kasir (`AuthController`)**: Login, registrasi akun kasir, dan logout aman menggunakan proteksi session regeneration serta enkripsi password (`Hash::make`).
- **Dashboard Ringkasan (`DashboardController`)**: Menampilkan statistik jumlah kategori, produk, pelanggan, total pendapatan valid (mengecualikan pesanan berstatus *Dibatalkan*), serta 5 transaksi terbaru.
- **CRUD Kategori & Produk (`CategoryController`, `ProductController`)**: Pengelolaan master data barang dengan validasi kode SKU unik, harga minimal, stok non-negatif, dan pencegahan *N+1 query* menggunakan Eloquent `with()` dan `withCount()`.
- **CRUD Pelanggan (`CustomerController`)**: Pendataan pelanggan terdaftar beserta riwayat jumlah transaksinya.
- **Transaksi Pesanan & Sinkronisasi Stok (`OrderController`)**:
  - Kalkulasi `total_price` otomatis di sisi server (`price * quantity`).
  - Validasi ketersediaan stok sebelum transaksi disimpan.
  - Menggunakan `DB::transaction()` agar pencatatan pesanan dan pengurangan/pengembalian stok (`decrement`/`increment`) berjalan atomik dan konsisten.

## Struktur Relasi Database (MySQL)
1. **`users`** `1 --- N` **`orders`** *(Kasir yang mencatat transaksi)*
2. **`categories`** `1 --- N` **`products`** *(Pengelompokan kategori barang)*
3. **`products`** `1 --- N` **`orders`** *(Produk yang dibeli dalam transaksi)*
4. **`customers`** `1 --- N` **`orders`** *(Pelanggan yang melakukan pembelian)*

## Cara Menjalankan Proyek (Instalasi Lokal)
1. **Clone repository**
   ```bash
   git clone [https://github.com/username-kalian/tokokita.git](https://github.com/username-kalian/tokokita.git)
   cd tokokita
   ```
2. **Install dependensi PHP**
   ```bash
   composer install
   ```
3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database MySQL di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tokokita
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Jalankan Migrasi & Seeder Data Awal**
   ```bash
   php artisan migrate --seed
   ```
5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000` menggunakan akun kasir default:
   - **Email**: `kasir@gmail.com`
   - **Password**: `password123`

## Pembagian Tugas Kelompok
- **Anggota 1 (Nabil)**: Setup proyek & arsitektur database, Autentikasi Manual (`AuthController`), Layout Bootstrap 5 & Dashboard (`DashboardController`), serta modul CRUD Kategori & Produk (`CategoryController`, `ProductController`).
- **Anggota 2 (Daffa)**: Modul CRUD Pelanggan (`CustomerController`) dan Transaksi Pesanan beserta logika sinkronisasi stok (`OrderController`).