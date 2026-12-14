# KostCare

KostCare adalah aplikasi Laravel monolitik untuk layanan kebersihan kos/asrama mahasiswa Telkom University. Aplikasi menggunakan Blade, Eloquent, migration, seeder, middleware role, dan Bootstrap 5.

## Persyaratan

- PHP 8.2 atau lebih baru dan Composer
- Laravel 12 (sudah tersedia pada project)
- MySQL/MariaDB melalui XAMPP, atau SQLite untuk pengembangan cepat
- Browser modern; Bootstrap 5 dimuat dari CDN

## Instalasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

### Database MySQL (XAMPP)

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buat database bernama `kostcare_dat` melalui phpMyAdmin atau MySQL.
3. Ubah konfigurasi berikut di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kostcare_dat
DB_USERNAME=root
DB_PASSWORD=
```

Untuk memakai SQLite, atur `DB_CONNECTION=sqlite` dan pastikan `database/database.sqlite` tersedia.

Lanjutkan dengan:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun demo

Seeder membuat akun demo berikut. **Ketiganya memakai password `Kostcare123!`.** Ganti password demo sebelum aplikasi dipakai di lingkungan bersama/produksi.

| Role | Email |
|---|---|
| Admin | `admin@kostcare.test` |
| Mahasiswa | `mahasiswa@kostcare.test` |
| Cleaner | `cleaner@kostcare.test` |

Seeder juga menyediakan tiga paket layanan contoh. Seeder dapat dijalankan kembali dengan aman:

```powershell
php artisan db:seed
```

## Modul aplikasi

- **Mahasiswa:** melihat katalog layanan, membuat/melihat/mengubah pesanan yang belum diverifikasi, dan membatalkan pesanan yang belum ditugaskan. Data pesanan dibatasi berdasarkan pemilik.
- **Cleaner:** melihat pekerjaan terverifikasi yang belum ditugaskan, mengambil pekerjaan dengan transaksi database, melihat alamat, mengunggah foto sebelum/sesudah, serta memperbarui status.
- **Admin:** memverifikasi dan membatalkan pesanan, mengelola paket layanan, melihat cleaner, serta membuat, mengganti, dan melepas penugasan.

Status pesanan: `pending`, `verified`, `in_progress`, `completed`, `cancelled`. Status pekerjaan: `menunggu`, `diterima`, `sedang_dikerjakan`, `selesai`. Petugas harus mengunggah foto sebelum memulai dan foto sesudah menyelesaikan pekerjaan.

Autentikasi memakai session Laravel yang sederhana tanpa Breeze. Route tiap modul menggunakan middleware role. Foto bukti disimpan di disk `public` pada `storage/app/public/work-evidences`; jalankan `php artisan storage:link` agar dapat ditampilkan.

## Pengujian

```powershell
php artisan test
```

Pengujian fitur menggunakan SQLite in-memory dan mencakup alur login/logout, pembatasan role, kepemilikan pesanan, dan pengambilan pekerjaan oleh satu cleaner.
