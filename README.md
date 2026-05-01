# Project Phonebook

A simple phonebook web application using PHP and MySQL.

## Struktur Project

- `backend/` - PHP backend logic
  - `koneksi.php` - database connection
  - `users.php` - user management functions
  - `kontak.php` - contact management functions
  - `proses_login.php` - login processing
  - `proses_register.php` - registration processing
- `frontend/` - frontend application files
  - `public/` - public pages and scripts
  - `templates/` - reusable HTML/PHP templates
- `db_project_phonebook.sql` - SQL script for creating database and tables

## Database

Database name: `db_project_phonebook`

The SQL file creates two tables:
- `users`
- `kontak`

## Instalasi

1. Pastikan server web lokal (misalnya Laragon) sudah berjalan.
2. Import file `db_project_phonebook.sql` ke MySQL.
3. Sesuaikan detail database di `backend/koneksi.php` jika diperlukan.
4. Akses aplikasi melalui browser.

## Penggunaan

- Buka `frontend/public/register.php` untuk membuat akun baru.
- Login melalui `frontend/public/login.php`.
- Admin dapat memverifikasi akun pengguna.
- Setelah login, pengguna dapat menambahkan, mengedit, dan menghapus kontak.

## Catatan

- Password saat ini disimpan dalam bentuk teks biasa di database.
- Untuk produksi, gunakan hashing password dan sanitasi input lebih baik.
