# Aplikasi Perpustakaan Sederhana

Aplikasi web manajemen perpustakaan: data buku & kategori, anggota, serta pencatatan peminjaman dan pengembalian.
Dibuat dengan HTML5, CSS3 native, PHP Native (tanpa framework), dan MySQL (mysqli).

**Pembuat:** Daiva Rafa Arkandisa | NIM 2511102441240 | Kelas N2 | Teknik Informatika, Universitas Muhammadiyah Kalimantan Timur

## Fitur
- Register, login, logout (`$_SESSION`, `password_hash()` / `password_verify()`)
- Dua peran: **admin** dan **anggota**
- CRUD kategori, buku (relasi `kategori` -> `buku`), dan peminjaman
- Pencarian (`LIKE`) dan filter kategori/status
- Upload sampul buku (validasi ekstensi, MIME, maks. 2 MB)
- Keamanan: prepared statements, `htmlspecialchars()`, token CSRF, proteksi halaman dengan session
- Tampilan responsif (Flexbox, Grid, Media Queries) tanpa framework CSS

## Instalasi di Localhost (XAMPP / Laragon)
1. Ekstrak folder proyek ini ke `C:\xampp\htdocs\project-web` (Laragon: `C:\laragon\www\project-web`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih file `database.sql`, klik **Go**.
   (Database `perpustakaan` dibuat otomatis oleh file tersebut.)
4. Jika MySQL memakai password, ubah `config/koneksi.php`. Default XAMPP: user `root`, password kosong.
5. Buka `http://localhost/project-web/` di browser.

## Akun Demo
| Peran | Username | Password |
|-------|----------|----------|
| Admin | `admin` | `admin123` |
| Anggota | `anggota1` | `anggota123` |

## Struktur Folder
```
project-web/
├── assets/css/style.css
├── assets/uploads/        # gambar sampul yang diunggah
├── config/koneksi.php
├── includes/              # header, footer, form buku, fungsi bantu
├── auth/                  # login, register, logout
├── pages/                 # dashboard, kategori, buku, peminjaman
├── database.sql
└── index.php              # katalog publik
```
