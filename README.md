# FlipPlay — Modul 5 & Modul 6 Demo

FlipPlay adalah aplikasi katalog media (anime, manga, novel, dan drama) dengan REST API Laravel, autentikasi JWT, role `user`/`creator`, Creator Studio, unggah cover, dan frontend JavaScript.

## Teknologi

- Laravel 12, PHP 8.3+
- MySQL
- JWT (`php-open-source-saver/jwt-auth`)
- Frontend HTML, CSS, JavaScript murni (ES Modules)

## 1. Persiapan backend

Pastikan MySQL Laragon aktif dan database `flipplay_modul6` sudah dibuat. Salin `.env.example` menjadi `.env` bila belum ada, lalu sesuaikan kredensial database. Jangan menimpa `.env` aktif jika sudah berisi konfigurasi lokal yang benar.

```bash
composer install
php artisan key:generate
php artisan jwt:secret
php artisan optimize:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Backend berjalan di `http://127.0.0.1:8000`.

Jika database sudah dimigrasikan sebelumnya dan hanya ingin menambahkan konten demo:

```bash
php artisan db:seed
```

Seeder bersifat aman dijalankan ulang: akun creator diperbarui berdasarkan email, user demo dibuat jika belum ada, dan konten demo dibuat/diperbarui berdasarkan judul.

## 2. Menjalankan frontend

Buka terminal PowerShell kedua:

```powershell
cd frontend
php -S 127.0.0.1:5500 -t .
```

Buka `http://127.0.0.1:5500` di browser. Frontend memakai satu konfigurasi API di `frontend/assets/js/config.js`:

```js
export const API_BASE_URL = 'http://127.0.0.1:8000/api';
```

Jika alamat backend berubah, ubah nilai tersebut saja.

## 3. Akun demo

| Role | Email | Password |
|---|---|---|
| User | `test@example.com` | `password` |
| Creator | `creator@flipplay.test` | `Creator123!` |

Registrasi dari UI selalu menghasilkan role `user`. Role tidak dapat dipilih dari form register. Akun creator disediakan oleh `CreatorSeeder`.

## 4. Alur demo Modul 6

1. Buka frontend, registrasi akun baru, lalu login.
2. Pastikan halaman Discover menampilkan konten dari API dan menu Creator Studio tidak terlihat untuk role user.
3. Coba buka `http://127.0.0.1:5500/#creator`; user akan diarahkan kembali dan diberi pesan akses.
4. Logout, lalu login sebagai creator.
5. Buka Creator Studio, tambah konten. Coba kirim form kosong untuk melihat validasi per field.
6. Tambah konten valid dan pilih cover JPG/PNG/WEBP (maksimal 10 MB). Form dikirim sebagai `FormData`.
7. Pastikan konten baru tampil di Discover dan URL cover dapat dibuka.
8. Edit atau hapus salah satu konten. Penghapusan meminta konfirmasi.
9. Saat login sebagai creator, hapus `flipplay_token` dari Application > Local Storage di DevTools, lalu lakukan aksi protected. Aplikasi mengarahkan ke login dengan pesan sesi berakhir.
10. Login kembali, logout, lalu coba buka Creator Studio. Akses protected harus ditolak.

## 5. CORS dan upload

`config/cors.php` mengizinkan frontend lokal pada port 5500/5501. Jika memakai port lain, tambahkan origin tersebut. Laravel 12 menangani CORS melalui middleware bawaan.

File cover disimpan pada disk `public` di `storage/app/public/media`. Jalankan `php artisan storage:link`; URL publik dikirim oleh API melalui field `file_url`.

Pastikan `.env` lokal menggunakan:

```env
FILESYSTEM_DISK=public
```

## 6. Dokumentasi endpoint dan Postman

- Daftar endpoint dan role: [`docs/API_ENDPOINTS.md`](docs/API_ENDPOINTS.md)
- Importable Postman Collection: [`docs/FlipPlay-Modul6.postman_collection.json`](docs/FlipPlay-Modul6.postman_collection.json)

Postman Collection disertakan sebagai dokumen pendukung sesuai ketentuan modul. Alur demo utama Modul 6 tetap dilakukan melalui frontend.

## 7. Troubleshooting singkat

- `Failed to fetch`: pastikan `php artisan serve` aktif, URL pada `config.js` benar, dan origin frontend sudah ada di `config/cors.php`.
- 401: login ulang; token tidak ada, kedaluwarsa, atau tidak valid.
- 403: akun bukan creator; endpoint Creator Studio hanya untuk role creator.
- Gambar tidak tampil: pastikan `FILESYSTEM_DISK=public`, `php artisan storage:link` sudah dijalankan, dan file ada di `storage/app/public/media`.
- Port 5500 digunakan: jalankan frontend di 5501 dan tambahkan origin 5501 di CORS.
