# Panduan Fitur CRUD Destinasi + Upload File (TOUGAR)

## Menjalankan
```
composer install            # jika folder vendor belum ada
php artisan migrate         # membuat tabel destinasis
php artisan storage:link    # WAJIB, agar file di storage/app/public bisa diakses
php artisan serve
```
Login (akun seeder): `php artisan db:seed` -> user biasa bisa juga mendaftar di /register.
Buka: http://localhost:8000/kelola-destinasi

## Yang dibuat
| Ketentuan | Implementasi |
|---|---|
| a. CRUD resource controller + resource route | `app/Http/Controllers/DestinasiController.php`, `Route::resource('kelola-destinasi', ...)` di `routes/web.php` |
| b. Upload file + validasi jenis & ukuran | gambar: jpg/jpeg/png/webp maks 2 MB (wajib); brosur: pdf maks 5 MB (opsional) |
| c. Tampil/unduh + hapus file saat ubah/hapus | `<img src="storage/...">`, tombol Unduh Brosur; `Storage::disk('public')->delete()` di `update()` dan `destroy()` |
| d. Middleware auth | route resource berada di dalam `Route::middleware('auth')` |
| e. Bukti | lihat bawah |

## Bukti untuk laporan (screenshot)
1. phpMyAdmin -> database `tougar` -> tabel `destinasis` -> kolom `gambar` dan `brosur` (berisi path, mis. `destinasi/gambar/abc123.jpg`).
2. Folder `storage/app/public/destinasi/gambar` dan `storage/app/public/destinasi/brosur` (File Explorer/VS Code).
3. Tampilan halaman index, create, edit, show, dan notifikasi validasi error (coba upload file .txt atau gambar > 2 MB).
4. Coba akses /kelola-destinasi tanpa login -> diarahkan ke halaman login.
5. Setelah edit (ganti gambar) / hapus data, tunjukkan file lama hilang dari folder storage.
