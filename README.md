# Inventaris Barang

## Deskripsi Aplikasi

Inventaris Barang adalah aplikasi web untuk mencatat dan mengelola persediaan barang gudang. Pencatatan manual sering menyebabkan stok tidak akurat, barang menipis tidak terdeteksi, dan riwayat keluar-masuk barang sulit ditelusuri. Aplikasi ini menyelesaikan masalah tersebut dengan menyimpan data barang, kategori, supplier, serta transaksi stok masuk dan keluar di dalam database. Setiap transaksi otomatis memperbarui jumlah stok barang, dan dashboard menampilkan ringkasan persediaan serta daftar barang yang stoknya menipis. Pengguna wajib login sebelum dapat mengakses data.

## Fitur Utama

- Autentikasi login dan logout dengan session Laravel. Setiap halaman pengelolaan hanya dapat diakses setelah login.
- CRUD Kategori: menambah, melihat, mengubah, dan menghapus kategori barang.
- CRUD Supplier: mengelola data pemasok beserta kontak dan alamatnya.
- CRUD Barang: mengelola kode barang, nama, kategori, supplier, satuan, stok, stok minimum, dan harga satuan.
- CRUD Transaksi Stok: mencatat barang masuk dan keluar. Stok barang otomatis bertambah atau berkurang, serta dikembalikan saat transaksi diubah atau dihapus. Transaksi barang keluar ditolak jika stok tidak mencukupi.
- Manajemen Pengguna khusus administrator: menambah, mengubah, dan menghapus akun pengguna.
- Dashboard berisi total barang, total stok, jumlah stok menipis, nilai persediaan, transaksi terbaru, dan daftar barang dengan stok menipis.
- Pencarian dan filter data barang berdasarkan kategori serta status stok.
- Validasi input pada seluruh form, meliputi field wajib, format email, batas panjang teks, nilai numerik minimal, dan data unik.
- Authorization berbasis role: halaman manajemen pengguna hanya dapat dibuka oleh administrator.
- CSRF protection pada semua form yang melakukan perubahan data.

## Cara Menjalankan Aplikasi

Prasyarat:

- PHP 8.3 atau lebih baru beserta ekstensi `pdo_sqlite` (atau `pdo_mysql` jika memakai MySQL)
- Composer

Langkah menjalankan:

```bash
git clone <url-repository> inventaris-laravel
cd inventaris-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasi database (default menggunakan SQLite):

```bash
touch database/database.sqlite
```

Jika ingin memakai MySQL, ubah bagian berikut pada `.env` lalu buat database kosong terlebih dahulu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration beserta data contoh, lalu nyalakan server:

```bash
php artisan migrate --seed
php artisan serve
```

Aplikasi dapat dibuka di `http://127.0.0.1:8000`.

Akun login contoh:

| Role | Email | Password |
|---|---|---|
| Administrator | admin@inventaris.test | password |
| Staff | staff@inventaris.test | password |

## Teknologi yang Digunakan

- Laravel 13 (PHP framework)
- PHP 8.3
- SQLite sebagai database default (mendukung MySQL)
- Bootstrap 5.3.3 dan Bootstrap Icons 1.11.3 melalui CDN
- Eloquent ORM, Blade Template, dan Laravel Validation
