# BookStore Laravel

Aplikasi `BookStore` berbasis Laravel untuk tugas praktik `Junior Web Developer`.

## Ringkasan

Project ini dibuat agar sesuai dengan dokumen tugas `FR.IA.02. Tugas Praktik Junior Web Developer`, dengan 2 aktor utama:

- `Admin`
- `User`

Website berjalan di XAMPP dan menggunakan MySQL.

## Fitur Sesuai Tugas

### Admin

- Login admin
- Dashboard admin
- Add / Update / Delete kategori buku
- Add / Update / Delete data buku
- Upload cover buku dari file lokal
- List user yang sudah terdaftar
- List pesanan buku dari user
- Update status pesanan
- Lihat pesan dari user

### User

- Registrasi user
- Login user
- Landing page
- Dashboard user setelah login
- Halaman daftar buku
- Pencarian buku
- Detail buku
- About Us
- Contact to Admin
- Add to cart
- Checkout dengan `Payment at Delivery`
- Riwayat pesanan

## Teknologi

- Laravel
- PHP
- MySQL
- Bootstrap
- Blade
- XAMPP

## Akun Demo

### Admin

- Email: `admin@bookhaven.test`
- Password: `password123`

### User

- Email: `user@bookhaven.test`
- Password: `password123`

## Menjalankan Project

1. Pastikan `Apache` dan `MySQL` di XAMPP aktif.
2. Pindahkan folder project ke `C:\xampp\htdocs\bookstore` agar URL sesuai konfigurasi bawaan.
3. Buat database MySQL bernama `bookstore_laravel` di phpMyAdmin.
4. Pastikan file `.env` berisi konfigurasi berikut:

```env
APP_URL=http://localhost/bookstore/public
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore_laravel
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan perintah berikut dari folder project:

```bash
php artisan migrate --seed
php artisan storage:link
```

6. Buka aplikasi melalui:

- [http://localhost/bookstore-laravel/public](http://localhost/bookstore-laravel/public)
- [http://localhost/bookstore/public](http://localhost/bookstore/public)

## Checklist Cepat Sebelum Demo

- Pastikan `Apache` dan `MySQL` berstatus `Running` di XAMPP.
- Pastikan database `bookstore_laravel` sudah terisi setelah `php artisan migrate --seed`.
- Pastikan folder `public/storage` sudah terhubung setelah `php artisan storage:link`.
- Login admin untuk demo CRUD dan monitoring.
- Login user untuk demo pencarian buku, cart, checkout, dan riwayat pesanan.

## Struktur Fitur Penting

- Landing page: `resources/views/store/home.blade.php`
- Dashboard user: `resources/views/store/dashboard.blade.php`
- Dashboard admin: `resources/views/admin/dashboard.blade.php`
- Kelola buku admin: `resources/views/admin/books/index.blade.php`
- Route utama: `routes/web.php`
- Store route: `routes/web/store.php`
- Admin route: `routes/web/admin.php`

## Catatan Tugas

Dokumen tugas juga meminta:

- mockup / rancangan UI
- upload project ke GitHub
- laporan Word berisi link GitHub, link mockup, dan screenshot aplikasi

Project web ini sudah disiapkan untuk bagian implementasi aplikasinya. Bagian mockup, GitHub, dan laporan bisa dilanjutkan sebagai tahap pengumpulan.
