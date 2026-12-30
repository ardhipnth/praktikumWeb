# FlipPlay â€” Modul 5 & Modul 6

## 1. Project Overview

FlipPlay merupakan aplikasi katalog media digital yang menyediakan informasi mengenai anime, manga, novel, dan drama.

Project ini dikembangkan menggunakan Laravel sebagai backend REST API, MySQL sebagai database, JWT untuk autentikasi, serta HTML, CSS, dan JavaScript sebagai frontend.

Aplikasi memiliki dua jenis pengguna, yaitu `user` dan `creator`. Creator memiliki akses ke Creator Studio untuk mengelola konten media, sedangkan user dapat menjelajahi katalog media.

## 2. Fitur Utama

### Authentication

- Registrasi akun.
- Login menggunakan JWT.
- Logout.
- Validasi token dan penanganan sesi.
- Pembatasan akses berdasarkan role.

### User

- Melihat katalog media.
- Menjelajahi konten.
- Mengakses halaman Discover.
- Tidak memiliki akses ke Creator Studio.

### Creator

- Mengakses Creator Studio.
- Menambahkan konten media.
- Mengubah informasi media.
- Menghapus konten media.
- Mengunggah cover media.

### Media Management

- Mendukung kategori anime, manga, novel, dan drama.
- Validasi input.
- Upload cover JPG, PNG, dan WEBP.
- Penyimpanan gambar menggunakan Laravel Storage.

## 3. Technology Stack

| Teknologi             | Kegunaan                       |
| --------------------- | ------------------------------ |
| PHP 8.3+              | Bahasa backend                 |
| Laravel 12            | Framework backend dan REST API |
| MySQL                 | Database                       |
| JWT Auth              | Autentikasi pengguna           |
| HTML                  | Struktur frontend              |
| CSS                   | Tampilan frontend              |
| JavaScript ES Modules | Interaksi dan integrasi API    |
| Laragon               | Local development environment  |
| Postman               | Pengujian API                  |

## 4. Project Structure

Berikut struktur direktori utama project FlipPlay:

```text
FlipPlay-Laravel/
â”‚
â”œâ”€â”€ app/
â”‚   â””â”€â”€ Http/
â”‚       â”œâ”€â”€ Controllers/
â”‚       â”‚   â””â”€â”€ Api/
â”‚       â”œâ”€â”€ Middleware/
â”‚       â”œâ”€â”€ Requests/
â”‚       â””â”€â”€ Resources/
â”‚   â”œâ”€â”€ Models/
â”‚   â””â”€â”€ Providers/
â”‚
â”œâ”€â”€ bootstrap/
â”œâ”€â”€ config/
â”œâ”€â”€ database/
â”‚   â”œâ”€â”€ factories/
â”‚   â”œâ”€â”€ migrations/
â”‚   â””â”€â”€ seeders/
â”‚
â”œâ”€â”€ docs/
â”‚   â”œâ”€â”€ API_ENDPOINTS.md
â”‚   â””â”€â”€ FlipPlay-Modul6.postman_collection.json
â”‚
â”œâ”€â”€ frontend/
â”‚   â””â”€â”€ assets/
â”‚       â”œâ”€â”€ css/
â”‚       â””â”€â”€ js/
â”‚
â”œâ”€â”€ public/
â”‚   â””â”€â”€ storage/
â”‚
â”œâ”€â”€ resources/
â”‚   â”œâ”€â”€ css/
â”‚   â”œâ”€â”€ js/
â”‚   â””â”€â”€ views/
â”‚
â”œâ”€â”€ routes/
â”‚   â”œâ”€â”€ api.php
â”‚   â””â”€â”€ web.php
â”‚
â”œâ”€â”€ storage/
â”‚   â””â”€â”€ app/
â”‚       â””â”€â”€ public/
â”‚           â””â”€â”€ media/
â”‚
â”œâ”€â”€ tests/
â”‚   â”œâ”€â”€ Feature/
â”‚   â””â”€â”€ Unit/
â”‚
â”œâ”€â”€ .env.example
â”œâ”€â”€ .gitignore
â”œâ”€â”€ artisan
â”œâ”€â”€ composer.json
â”œâ”€â”€ composer.lock
â”œâ”€â”€ package.json
â”œâ”€â”€ phpunit.xml
â”œâ”€â”€ vite.config.js
â””â”€â”€ README.md
```

### Penjelasan direktori

| Direktori/File             | Fungsi                                           |
| -------------------------- | ------------------------------------------------ |
| `app/Http/Controllers`     | Menangani request dan response aplikasi          |
| `app/Http/Controllers/Api` | Controller untuk endpoint REST API               |
| `app/Http/Middleware`      | Mengatur autentikasi dan hak akses               |
| `app/Http/Requests`        | Validasi data dari request                       |
| `app/Http/Resources`       | Mengatur format data response API                |
| `app/Models`               | Model dan interaksi dengan database              |
| `app/Providers`            | Konfigurasi service provider Laravel             |
| `bootstrap`                | Proses bootstrap aplikasi Laravel                |
| `config`                   | Konfigurasi aplikasi                             |
| `database/migrations`      | Definisi dan perubahan struktur tabel            |
| `database/seeders`         | Pengisian data awal atau data demo               |
| `docs`                     | Dokumentasi API dan Postman Collection           |
| `frontend/assets/css`      | File stylesheet frontend                         |
| `frontend/assets/js`       | JavaScript, konfigurasi API, dan logika frontend |
| `public`                   | Direktori file publik                            |
| `resources`                | Resource frontend bawaan Laravel                 |
| `routes/api.php`           | Definisi endpoint REST API                       |
| `routes/web.php`           | Definisi route web Laravel                       |
| `storage/app/public/media` | Penyimpanan file cover media                     |
| `tests/Feature`            | Pengujian fitur aplikasi                         |
| `tests/Unit`               | Pengujian unit                                   |
| `.env.example`             | Template konfigurasi environment                 |
| `composer.json`            | Daftar dependency PHP                            |
| `package.json`             | Konfigurasi dependency JavaScript                |
| `artisan`                  | Command-line interface Laravel                   |

## 5. Application Architecture

FlipPlay menggunakan arsitektur frontend dan backend yang terintegrasi melalui REST API.

Alur komunikasi aplikasi:

```text
Frontend (HTML, CSS, JavaScript)
              |
              v
         REST API
              |
              v
       JWT Authentication
              |
              v
       Role Middleware
         /         \
        /           \
      User        Creator
        \           /
         \         /
          Controller
              |
              v
            Model
              |
              v
         MySQL Database
```

Penjelasan:

1. Frontend mengirimkan request ke backend Laravel.
2. Backend memproses request melalui route API.
3. JWT digunakan untuk memverifikasi identitas pengguna.
4. Middleware memeriksa hak akses berdasarkan role.
5. Controller memproses permintaan.
6. Model berinteraksi dengan database.
7. Backend mengirimkan response kepada frontend.

Untuk pengelolaan file cover, Laravel Storage digunakan untuk menyimpan file dan menyediakan URL publik melalui storage link.

## 6. System Requirements

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- MySQL.
- Laragon atau environment Laravel lainnya.
- Node.js dan npm jika diperlukan untuk proses build aset.
- Web browser.
- Postman untuk pengujian endpoint API.

## 7. Installation & Setup

### 7.1 Clone Project

```bash
git clone https://github.com/ardhipnth/praktikumWeb.git
cd FlipPlay-Laravel
```

Sesuaikan direktori jika project berada di dalam folder repository yang berbeda.

### 7.2 Install Dependency

```bash
composer install
```

### 7.3 Environment Configuration

Salin file `.env.example` menjadi `.env` jika file `.env` belum tersedia.

Contoh PowerShell:

```powershell
Copy-Item .env.example .env
```

Jangan menimpa `.env` lokal yang sudah memiliki konfigurasi benar.

### 7.4 Database Configuration

Buat database MySQL dengan nama:

```text
flipplay_modul6
```

Sesuaikan konfigurasi `.env`:

```env
APP_NAME=FlipPlay
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_modul6
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

### 7.5 Generate Application Key dan JWT Secret

Jalankan saat instalasi awal jika belum memiliki key:

```bash
php artisan key:generate
php artisan jwt:secret
```

Jangan mengganti key pada instalasi yang sudah berjalan tanpa alasan yang jelas.

### 7.6 Run Migration and Seeder

Untuk database baru:

```bash
php artisan migrate --seed
```

Untuk menjalankan seeder saja pada database yang sudah dimigrasikan:

```bash
php artisan db:seed
```

Seeder digunakan untuk menyediakan akun dan konten demo.

## 8. Running Application

### 8.1 Menjalankan Backend

Buka terminal pada root project:

```bash
php artisan optimize:clear
php artisan serve
```

Backend berjalan pada:

```text
http://127.0.0.1:8000
```

### 8.2 Menjalankan Frontend

Buka terminal PowerShell kedua:

```powershell
cd frontend
php -S 127.0.0.1:5500 -t .
```

Buka browser:

```text
http://127.0.0.1:5500
```

### 8.3 API Configuration

Konfigurasi alamat API berada pada:

```text
frontend/assets/js/config.js
```

Contoh:

```javascript
export const API_BASE_URL = "http://127.0.0.1:8000/api";
```

Jika alamat backend berubah, sesuaikan konfigurasi tersebut.

## 9. Demo Accounts

Berikut akun demo yang disediakan oleh aplikasi:

| Role    | Email                 | Password    |
| ------- | --------------------- | ----------- |
| User    | test@example.com      | password    |
| Creator | creator@flipplay.test | Creator123! |

Registrasi melalui frontend secara otomatis memberikan role `user`.

Role `creator` disediakan melalui `CreatorSeeder`.

## 10. Modul Authentication & Authorization

Aplikasi menggunakan JWT untuk autentikasi.

Setelah login berhasil, token digunakan untuk mengakses endpoint yang membutuhkan autentikasi.

Terdapat dua role utama:

| Role    | Hak akses                              |
| ------- | -------------------------------------- |
| User    | Mengakses fitur katalog dan fitur user |
| Creator | Mengakses katalog dan Creator Studio   |

Middleware digunakan untuk membatasi akses endpoint berdasarkan role.

User tidak diperbolehkan mengakses endpoint khusus Creator Studio.

## 11. Creator Studio

Creator Studio merupakan fitur khusus untuk pengelolaan konten media oleh creator.

Fitur yang tersedia:

1. Menampilkan daftar media.
2. Menambahkan media baru.
3. Mengubah informasi media.
4. Menghapus media.
5. Mengunggah cover media.

Upload cover menggunakan `FormData` agar data teks dan file dapat dikirim melalui request.

File cover disimpan pada:

```text
storage/app/public/media
```

Untuk membuat akses publik:

```bash
php artisan storage:link
```

API menyediakan URL cover melalui field `file_url`.

Batas ukuran file upload yang diterapkan pada alur demo adalah maksimal 10 MB.

## 12. API Documentation & Postman

Dokumentasi endpoint tersedia pada:

- [API Endpoints](docs/API_ENDPOINTS.md)
- [Postman Collection](docs/FlipPlay-Modul6.postman_collection.json)

Postman Collection dapat diimpor ke Postman untuk membantu pengujian endpoint.

Dokumentasi API mencakup informasi endpoint, HTTP method, autentikasi, role, dan fungsi endpoint.

## 13. Testing & Demo Flow

### User Flow

1. Buka halaman frontend.
2. Registrasi akun baru.
3. Login menggunakan akun user.
4. Pastikan halaman Discover menampilkan data katalog.
5. Pastikan menu Creator Studio tidak tersedia.
6. Coba akses halaman Creator Studio secara langsung.
7. Pastikan akses ditolak atau pengguna diarahkan kembali.

### Creator Flow

1. Login menggunakan akun creator.
2. Buka Creator Studio.
3. Tambahkan media baru.
4. Uji validasi dengan mengirim form kosong.
5. Tambahkan media dengan data yang valid.
6. Upload cover media.
7. Pastikan media muncul di halaman Discover.
8. Edit informasi media.
9. Hapus media dan pastikan konfirmasi penghapusan berjalan.

### Authentication Testing

1. Login dengan akun valid.
2. Uji akses endpoint protected.
3. Uji akses dengan token tidak valid atau tidak tersedia.
4. Pastikan backend mengembalikan status autentikasi yang sesuai.
5. Logout dan pastikan sesi pengguna berakhir.

## 14. CORS & File Storage

Konfigurasi CORS berada pada:

```text
config/cors.php
```

Frontend lokal menggunakan port 5500 atau 5501.

Jika menggunakan port berbeda, sesuaikan daftar origin yang diizinkan.

Konfigurasi filesystem:

```env
FILESYSTEM_DISK=public
```

Pastikan storage link telah dibuat:

```bash
php artisan storage:link
```

## 15. Troubleshooting

| Masalah                   | Solusi                                         |
| ------------------------- | ---------------------------------------------- |
| Failed to fetch           | Periksa backend, API URL, dan konfigurasi CORS |
| HTTP 401                  | Login kembali atau periksa token JWT           |
| HTTP 403                  | Periksa role akun yang digunakan               |
| Gambar tidak tampil       | Periksa filesystem disk dan storage link       |
| Database connection error | Periksa konfigurasi database pada `.env`       |
| Port 5500 digunakan       | Gunakan port 5501 dan sesuaikan CORS           |
| Migration error           | Periksa koneksi database dan status migration  |

## 16. Project Notes

- File `.env` tidak boleh dibagikan ke repository publik.
- Gunakan `.env.example` sebagai template konfigurasi.
- Pastikan dependency diinstal menggunakan Composer.
- Pastikan database sudah tersedia sebelum menjalankan migration.
- Pastikan storage link tersedia sebelum menguji upload cover.

---

**Project:** FlipPlay
**Framework:** Laravel 12
**Database:** MySQL
**Authentication:** JWT
**Frontend:** HTML, CSS, JavaScript
**Project Scope:** Modul 5 & Modul 6 Demo
