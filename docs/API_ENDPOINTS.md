# FlipPlay API Endpoint Documentation

Base URL: `http://127.0.0.1:8000/api`

Token dikirim melalui header `Authorization: Bearer <token>`. Endpoint auth mengembalikan JSON langsung, sedangkan endpoint resource media menggunakan Laravel API Resource (`data`).

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/auth/register` | No | Public | Registrasi user baru; role otomatis `user`. |
| POST | `/auth/login` | No | Public | Login dan memperoleh `access_token`. |
| GET | `/auth/me` | JWT | user/creator | Mengambil identitas pengguna aktif. |
| POST | `/auth/logout` | JWT | user/creator | Invalidate token aktif. |
| GET | `/media` | No | Public | Daftar media, mendukung query `search` dan `type`. |
| GET | `/media/{media}` | No | Public | Detail media. |
| GET | `/creator-studio/media` | JWT | creator | Daftar media untuk Creator Studio. |
| POST | `/creator-studio/media` | JWT | creator | Membuat media; dapat menerima `file_path` sebagai gambar. |
| GET | `/creator-studio/media/{media}` | JWT | creator | Detail media untuk pengelolaan. |
| PUT/PATCH | `/creator-studio/media/{media}` | JWT | creator | Memperbarui media; upload file menggunakan multipart/form-data dan `_method=PUT`. |
| DELETE | `/creator-studio/media/{media}` | JWT | creator | Menghapus media dan file cover terkait. |
| GET | `/users/{user}` | JWT | user/creator | Melihat profil user. |
| GET | `/users/{user}/collection` | JWT | user/creator | Melihat koleksi media user. |
| POST | `/users/{user}/collection/{media}` | JWT | user/creator | Menambahkan media ke koleksi. |
| DELETE | `/users/{user}/collection/{media}` | JWT | user/creator | Menghapus media dari koleksi. |

## Contoh payload

### Register

```json
{
  "name": "Nama Pengguna",
  "email": "user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login

```json
{
  "email": "creator@flipplay.test",
  "password": "Creator123!"
}
```

Respons login berisi `user`, `access_token`, `token_type`, dan `expires_in`.

### Create media (multipart/form-data)

| Field | Type | Required |
|---|---|---|
| title | text | Yes |
| creator | text | Yes |
| genre | text | Yes |
| release_year | number | Yes |
| type | text (`anime`, `manga`, `novel`, `drama`) | Yes |
| file_path | file (JPG/JPEG/PNG/WEBP, max 10 MB) | No |

## Status code utama

- `200`: request berhasil.
- `201`: resource berhasil dibuat.
- `401`: token tidak ada/tidak valid/kedaluwarsa atau kredensial salah.
- `403`: role tidak memiliki izin.
- `404`: resource tidak ditemukan.
- `422`: validasi gagal; detail tersedia pada properti `errors` per field.
