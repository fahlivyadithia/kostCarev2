# REST API Admin

API Admin menggunakan bearer token Laravel Sanctum. Setelah mengambil perubahan dan memasang dependency, jalankan migration untuk membuat tabel token:

```bash
composer install
php artisan migrate
```

Login menggunakan akun Admin untuk mendapatkan token:

```http
POST /api/admin/login
Accept: application/json
Content-Type: application/json

{"email":"admin@kostcare.test","password":"Kostcare123!"}
```

Kirim token pada request berikutnya melalui header `Authorization: Bearer <token>`.

| Resource | Endpoint koleksi dan item | Method |
|---|---|---|
| Layanan | `/api/admin/services`, `/api/admin/services/{id}` | GET, POST, PUT, PATCH, DELETE |
| Cleaner | `/api/admin/cleaners`, `/api/admin/cleaners/{id}` | GET, POST, PUT, PATCH, DELETE |
| Penugasan | `/api/admin/assignments`, `/api/admin/assignments/{id}` | GET, POST, PUT, PATCH, DELETE |

Endpoint resource membutuhkan token Admin. `POST /api/admin/logout` mencabut token yang sedang digunakan. Kesalahan validasi mengembalikan JSON dengan status `400`; operasi create berhasil mengembalikan `201`.
