# FlipPlay API — Demo Modul 5 (Laravel 12, JWT + RBAC + Upload)

Lanjutan FlipPlay dari Modul 4. Ditambah **autentikasi JWT**, **otorisasi berbasis role** (`user` dan `creator`),
dan **Creator Studio**: area CRUD konten yang hanya bisa dipakai role `creator`, lengkap dengan upload thumbnail.

## Requirement
- PHP 8.2+ dengan ekstensi **sodium** aktif (`extension=sodium` di `php.ini`), Composer, MySQL (Laragon)

## Cara menjalankan (dari nol)
```bash
composer install
composer require php-open-source-saver/jwt-auth
copy .env.example .env                     # Linux/Mac: cp
php artisan key:generate
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret                     # menambah JWT_SECRET ke .env
```
1. Buat database kosong `flipplay_api` di HeidiSQL, lalu pastikan `.env`: `DB_DATABASE=flipplay_api`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong).
```bash
php artisan migrate:fresh --seed
php artisan storage:link                   # agar file upload bisa dibuka lewat URL publik
php artisan config:clear
php artisan serve
```
API aktif di `http://127.0.0.1:8000/api`. Server harus di-restart setiap `.env` berubah.

**Akun bawaan (seeder)**
| Role | Email | Password |
|---|---|---|
| creator | `creator@flipplay.id` | `creator12345` |
| user | `aditya@flipplay.id` / `sari@flipplay.id` | `password123` |

Akun `user` baru juga bisa dibuat lewat `POST /api/auth/register`. Akun `creator` **tidak** bisa dibuat lewat register.

## Endpoint
| Method | URL | Akses | Fungsi | Status |
|---|---|---|---|---|
| POST | `/api/auth/register` | public | Daftar (role selalu `user`) | 201 / 422 |
| POST | `/api/auth/login` | public | Login, mengembalikan `token` | 200 / 401 / 422 |
| GET | `/api/auth/me` | token | Data akun yang login | 200 / 401 |
| POST | `/api/auth/logout` | token | Token masuk blacklist | 200 / 401 |
| GET | `/api/media`, `/api/media/{id}` | public | Katalog media | 200 / 404 |
| GET | `/api/users`, `/api/users/{id}` | token | Daftar / detail pengguna | 200 / 401 |
| GET/POST/PATCH/DELETE | `/api/users/{id}/collection...` | token (pemilik) | Koleksi pribadi | 403 jika bukan pemilik |
| GET | `/api/creator/media` | **creator** | Daftar media milik creator | 200 / 401 / 403 |
| POST | `/api/creator/media` | **creator** | Tambah media (+ thumbnail) | 201 / 422 / 403 |
| GET | `/api/creator/media/{id}` | **creator** | Detail media | 200 / 404 / 403 |
| PATCH | `/api/creator/media/{id}` | **creator** | Ubah media | 200 / 422 / 403 |
| POST | `/api/creator/media/{id}` + `_method=PATCH` | **creator** | Ubah media + ganti thumbnail | 200 / 422 |
| DELETE | `/api/creator/media/{id}` | **creator** | Hapus media + file thumbnail | 200 / 403 / 404 |

Header untuk route yang butuh token: `Authorization: Bearer <token>` dan `Accept: application/json`.

## Pemetaan ke ketentuan Demo
| Ketentuan | Implementasi | File |
|---|---|---|
| 1. Autentikasi JWT | register, login, me, logout; token logout masuk blacklist | `app/Http/Controllers/AuthController.php`, `app/Models/User.php` (JWTSubject), `config/auth.php` (guard `api`, driver `jwt`) |
| 2. Middleware & proteksi route | `auth:api` pada route group protected; public dan protected terpisah | `routes/api.php` |
| 3. RBAC | role `user` (default) dan `creator`; middleware `role:creator`; role tidak ada di `$fillable`/request register; creator dari seeder | `app/Http/Middleware/CheckRole.php`, `bootstrap/app.php` (alias `role`), `database/seeders/CreatorSeeder.php`, migration `add_auth_columns_to_users_table` |
| 4. Creator Studio | CRUD Media di `/api/creator/media`, hanya role creator; creator hanya mengelola media miliknya (`creator_id`) | `app/Http/Controllers/Creator/MediaController.php` |
| 5. File upload | `thumbnail`: image, jpg/jpeg/png/webp, maks 2 MB, disk `public`, URL publik di `thumbnail_url` | `StoreMediaRequest.php`, `Creator/MediaController.php`, `MediaResource.php` |
| 6. Pengujian Postman | 43 request, sukses dan gagal (401, 403, 404, 422) | `postman/FlipPlay-API-Modul5.postman_collection.json` |

## Pengujian Postman
1. Import `postman/FlipPlay-API-Modul5.postman_collection.json` (Ctrl+O). Variabel `base_url` sudah `http://127.0.0.1:8000/api`.
2. Jalankan `php artisan migrate:fresh --seed` agar data bersih, lalu `php artisan serve`.
3. **Run collection** folder 1 sampai 5 secara berurutan (token dan id tersimpan otomatis oleh script). Request berlabel `[GAGAL]` memang sengaja menghasilkan 401/403/404/422 dan test-nya lulus bila kodenya sesuai.
4. Folder **6 (manual)**: Runner tidak bisa memilih file. Jalankan satu per satu, pada field `thumbnail` pilih gambar `.jpg/.png` (201) atau file `.txt` (422).

## Catatan desain
- **401 vs 403**: 401 = belum login / token tidak valid / sudah logout. 403 = sudah login tetapi role-nya tidak berhak.
- **Role tidak dari register**: `role` tidak ada di `$fillable` dan tidak divalidasi di `RegisterRequest`, jadi pengguna tidak bisa mendaftar sebagai creator. Akun creator dibuat server lewat `forceFill` di seeder.
- **Password** di-hash otomatis oleh cast `'hashed'` pada model `User`.
- **Thumbnail** disimpan di `storage/app/public/thumbnails` dengan nama acak; file lama dihapus saat diganti atau saat media dihapus.
- **PATCH + file**: PHP tidak membaca multipart pada method PATCH, jadi ganti thumbnail lewat POST dengan field `_method=PATCH`.
- **Kepemilikan**: creator yang membuka media milik creator lain mendapat 403.
