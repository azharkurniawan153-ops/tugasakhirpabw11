# Panduan REST API TOUGAR (Tugas No. 2, Modul 11)

Penerapan materi Modul 11 pada project Tugas Akhir **TOUGAR | TOUR GARUT**.
Aplikasi web yang sudah ada (halaman Blade + CRUD `/kelola-destinasi`) tidak diubah; REST API ditambahkan di `routes/api.php`.

## Pemetaan ke ketentuan soal

| Ketentuan soal | Implementasi di TOUGAR |
|---|---|
| Minimal dua tabel berelasi | `destinasis` (+ `user_id`), `ulasans` (`destinasi_id`, `user_id`), `users`. Relasi: User hasMany Destinasi, User hasMany Ulasan, Destinasi hasMany Ulasan |
| CRUD | `Api\DestinasiController` dan `Api\UlasanController` |
| Login dengan token | `Api\AuthController` (register, login, me, logout) + Laravel Sanctum |
| Validasi (422) | 6 Form Request di `app/Http/Requests` |
| Upload file | `gambar` (jpg/jpeg/png/webp, maks 2 MB, wajib) dan `brosur` (PDF, maks 5 MB, opsional) pada destinasi |
| Pengujian Postman | `postman/TOUGAR-REST-API.postman_collection.json` |

## Langkah menjalankan (urut)

1. Ekstrak zip, buka terminal di folder project, lalu: `composer install`
2. Pasang Sanctum (Modul Langkah 10): `composer require laravel/sanctum`
   (file `routes/api.php`, migration token, dan `bootstrap/app.php` sudah disiapkan, jadi `php artisan install:api` tidak perlu dijalankan lagi)
3. Buat database `tougar` di phpMyAdmin (collation `utf8mb4_unicode_ci`). Cek `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=tougar`
4. `php artisan migrate`
5. `php artisan storage:link`
6. `php artisan config:clear`
7. `php artisan serve`, lalu cek `php artisan route:list --path=api` (harus muncul 16 route)
8. Import file collection ke Postman, jalankan berurutan (lihat bagian Pengujian)

## Penjelasan step by step (sesuai nomor langkah modul)

**Langkah 1-5 (project dan database):** project sudah ada, jadi cukup memakai database `tougar` pada `.env`.

**Langkah 6-9 (model dan migration):**
- `2026_11_27_000002_add_user_id_to_destinasis_table.php` menambah kolom `user_id` (pemilik destinasi, nullable) pada tabel `destinasis`.
- `2026_11_27_000003_create_ulasans_table.php` membuat tabel `ulasans` dengan `foreignId('destinasi_id')->constrained()` dan `foreignId('user_id')->constrained()`, serta unique (`destinasi_id`, `user_id`).
- `2026_11_27_000001_create_personal_access_tokens_table.php` adalah tabel token Sanctum.
- Model `Ulasan` baru, `Destinasi` dan `User` diberi relasi `hasMany` / `belongsTo`.

**Langkah 10-11 (route API dan error JSON):** `bootstrap/app.php` ditambah `api: routes/api.php` dan `shouldRenderJsonWhen(...)` agar semua error di `/api/*` berformat JSON. Pengaturan web (redirect ke login) tetap berjalan.

**Langkah 12-16 (CRUD):** `Api\DestinasiController` berisi index, show, store, update, destroy. Pencarian data memakai `findDestinasi()` yang mengirim 404 jika tidak ada.

**Langkah 17-20 (validasi):** `StoreDestinasiRequest`, `UpdateDestinasiRequest`, `StoreUlasanRequest`, `UpdateUlasanRequest`, `RegisterRequest`, `LoginRequest`. Data kosong atau salah (misalnya `harga_tiket` berisi huruf, `rating` 9) menghasilkan 422.

**Langkah 21-25 (registrasi):** `AuthController::register` memeriksa email dan username (409 jika sudah dipakai) dan menyimpan password dengan `Hash::make()`.

**Langkah 26-30 (login token):** model `User` memakai trait `HasApiTokens`. `login()` memeriksa `Hash::check()` (401 jika salah) lalu mengirim `access_token` dari `createToken()`.

**Langkah 31-33 (middleware dan kepemilikan):** route baca (GET) publik; tambah, ubah, hapus berada dalam `Route::middleware('auth:sanctum')`. `findOwnedDestinasi()` dan `findOwnedUlasan()` membandingkan `user_id` dengan pengguna login, jika bukan pemilik maka 403.

**Langkah 34-41 (upload file):**
- Kolom file sudah ada (`gambar`, `brosur`), jadi tidak perlu migration kolom baru.
- `store()` menyimpan file dengan `->store('destinasi/gambar', 'public')`.
- `update()` menghapus file lama dengan `Storage::disk('public')->delete()` saat diganti, dan `hapus_brosur=1` menghapus brosur saja.
- `destroy()` menghapus kedua file lalu data.
- Endpoint publik `GET /api/destinasi/{id}/gambar` dan `/brosur` membuka file. Model memakai `$hidden` (menyembunyikan path) dan `$appends` (`gambar_url`, `brosur_url`) untuk JSON.
- Ubah data yang membawa file: kirim **POST** dengan field `_method=PATCH` (method spoofing).

Berbeda dengan contoh modul (folder private), file disimpan di disk `public` karena CRUD web TOUGAR sudah memakai folder `storage/app/public` dan menampilkan gambar lewat `storage:link`. Dengan begitu data dari web dan API saling kompatibel.

**Langkah 42-44 (CORS dan pemeriksaan akhir):** `config/cors.php` dan `FRONTEND_URL` di `.env`. Jalankan `php artisan route:list --path=api`.

## Daftar endpoint (16 route)

| Method | URL | Token | Keterangan |
|---|---|---|---|
| POST | /api/auth/register | - | Registrasi (201 / 409 / 422) |
| POST | /api/auth/login | - | Login, dapat token (200 / 401) |
| GET | /api/auth/me | Ya | Profil |
| POST | /api/auth/logout | Ya | Hapus token |
| GET | /api/destinasi | - | Semua destinasi |
| GET | /api/destinasi/{id} | - | Satu destinasi + ulasan |
| POST | /api/destinasi | Ya | Tambah (form-data, upload) |
| PATCH | /api/destinasi/{id} | Ya (pemilik) | Ubah (file: POST + `_method=PATCH`) |
| DELETE | /api/destinasi/{id} | Ya (pemilik) | Hapus + file |
| GET | /api/destinasi/{id}/gambar | - | Buka gambar |
| GET | /api/destinasi/{id}/brosur | - | Buka brosur PDF |
| GET | /api/destinasi/{id}/ulasan | - | Ulasan sebuah destinasi |
| GET | /api/ulasan/{id} | - | Satu ulasan |
| POST | /api/destinasi/{id}/ulasan | Ya | Tambah ulasan (409 jika sudah pernah) |
| PATCH | /api/ulasan/{id} | Ya (pemilik) | Ubah ulasan |
| DELETE | /api/ulasan/{id} | Ya (pemilik) | Hapus ulasan |

Catatan: destinasi yang dibuat lewat CRUD web lama tidak punya pemilik (`user_id` kosong), sehingga tidak bisa diubah/dihapus lewat API (403). Destinasi yang dibuat lewat API otomatis punya pemilik.

## Pengujian di Postman

1. Import `postman/TOUGAR-REST-API.postman_collection.json`. Variabel `base_url` = `http://localhost:8000`.
2. Jalankan folder **1. Auth** berurutan. Token Budi dan Andi tersimpan otomatis di variabel collection.
3. Folder **2. Destinasi**: pada request yang memakai form-data, pilih file di kolom `gambar` / `brosur` (klik "Select Files"). Request 5 pakai file bertipe salah (misal `.ino`), request 6 pakai gambar > 2 MB.
4. Folder **3. Ulasan**, lalu folder **4. Akhir**.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Register Budi dan Andi | 201 |
| 2 | Register email sama | 409 |
| 3 | Register data salah | 422 |
| 4 | Login benar / password salah | 200 / 401 |
| 5 | POST destinasi tanpa token | 401 |
| 6 | POST destinasi + gambar + brosur (token Budi) | 201 |
| 7 | Tipe file salah / gambar > 2 MB | 422 |
| 8 | GET destinasi 9999 | 404 |
| 9 | Buka gambar dan brosur | 200 |
| 10 | Andi ubah / hapus destinasi Budi | 403 |
| 11 | Budi ganti gambar (POST + `_method=PATCH`) | 200, file lama terhapus |
| 12 | Budi hapus brosur (`hapus_brosur`) | 200, `brosur_url` null |
| 13 | Ulasan Andi (201), ulasan kedua (409), rating 9 (422) | sesuai |
| 14 | Budi ubah / hapus ulasan Andi | 403 |
| 15 | Andi ubah / hapus ulasannya sendiri | 200 |
| 16 | Budi hapus destinasi | 200, file ikut terhapus |
| 17 | Logout lalu `/me` token lama | 200 lalu 401 |

## Bukti untuk laporan (screenshot)

1. Postman: setiap pengujian di tabel di atas (nomor dan keterangan gambar).
2. phpMyAdmin: tabel `destinasis` (kolom `user_id`, `gambar`, `brosur`), `ulasans`, `users` (password berawalan `$2y$`), `personal_access_tokens`.
3. Folder `storage/app/public/destinasi/gambar` dan `.../brosur` sebelum dan sesudah ganti/hapus.
4. Terminal: `php artisan route:list --path=api`.
5. Lampiran: link GitHub dan export collection Postman. Folder `vendor` dan `.env` tidak perlu diunggah.
