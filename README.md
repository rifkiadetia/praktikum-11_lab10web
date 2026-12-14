# Praktikum 11 – Autentikasi dan Manajemen Sesi PHP

Mata Kuliah : Pemrograman Web
Nama / NIM : Rifki Ade Tia
Kelas : I253C

Project ini merupakan lanjutan **Praktikum 10 (PHP OOP dan Framework Modular)**. Struktur `class/`, `module/`, `template/`, front controller `index.php`, routing whitelist, dan CRUD artikel tetap dipertahankan. Pada Praktikum 11 ditambahkan fitur registrasi, login, logout, manajemen session, pembatasan akses route, dan hak akses berbasis role.

---

## 1. Fitur

- Registrasi pengguna dengan validasi server-side dan password di-hash (`password_hash()`).
- Login dengan `password_verify()` dan `session_regenerate_id(true)`.
- Logout yang menghapus data session, cookie session, dan menghancurkan session.
- Dashboard dan halaman profil (hanya untuk pengguna yang sudah login).
- Route tambah, ubah, dan hapus artikel dilindungi login.
- Role `admin` untuk route pengelolaan (`/admin/kelola`), dicek di sisi server.
- Menu sidebar berubah sesuai status login.

---

## 2. Struktur Direktori

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                  (front controller + router + proteksi route)
├── database.sql               (Praktikum 10)
├── database_praktikum11.sql   (migrasi tabel users)
├── assets/css/style.css
├── class/
│   ├── Database.php           (+ findUserByEmail, registerUser)
│   ├── Form.php
│   └── Auth.php               [BARU]
├── module/
│   ├── artikel/               (CRUD Praktikum 10)
│   ├── auth/                  [BARU] register.php, login.php, logout.php
│   ├── dashboard/             [BARU] index.php
│   ├── profil/                [BARU] index.php
│   └── admin/                 [BARU] kelola.php
└── template/
    ├── header.php
    ├── sidebar.php            (menu dinamis sesuai status login)
    └── footer.php
```

---

## 3. Konfigurasi dan Cara Menjalankan

**Kebutuhan:** XAMPP/Laragon (Apache + MySQL/MariaDB, PHP 8+), browser.

1. Letakkan folder project di `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import `database.sql` (membuat database `latihan_oop`, tabel `users` dan `artikel`).
5. Jalankan `database_praktikum11.sql` pada tab **SQL** untuk menambah kolom autentikasi.
6. Sesuaikan koneksi database di `config.php` bila perlu:

   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop"
   ];
   ```

7. Jika nama folder berbeda, ubah `BASE_URL` di `index.php` dan `RewriteBase` di `.htaccess`.
8. Pastikan `mod_rewrite` aktif dan `AllowOverride All` pada Apache.
9. Buka `http://localhost/lab10_php_oop/auth/register`.

---

## 4. Perubahan Skema Tabel `users`

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | |
| nama | VARCHAR(100), NOT NULL | |
| email | VARCHAR(120), NOT NULL, UNIQUE | |
| password_hash | VARCHAR(255), NOT NULL | hasil `password_hash()` |
| role | VARCHAR(20), NOT NULL, DEFAULT `user` | `user` atau `admin` |

Catatan: role `admin` tidak tersedia pada form registrasi. Role hanya diubah manual melalui database.

---

## 5. Daftar Route

| Route | Akses |
|---|---|
| `/artikel/index` | Publik (tombol aksi hanya tampil saat login) |
| `/artikel/tambah` | Login |
| `/artikel/ubah?id=` | Login |
| `/artikel/hapus` (POST) | Login |
| `/auth/register` | Publik |
| `/auth/login` | Publik |
| `/auth/logout` | Publik |
| `/dashboard/index` | Login |
| `/profil/index` | Login |
| `/admin/kelola` | Login + role `admin` |
| Route lain | 404 |

Router memakai whitelist: path file tidak pernah dibentuk langsung dari input URL.

---

## 6. Alur Autentikasi

1. Pengguna mengirim email dan password pada form login (POST).
2. Server mencari akun dengan `findUserByEmail()` (prepared statement).
3. `password_verify()` mencocokkan password dengan `password_hash`.
4. Jika cocok: `session_regenerate_id(true)`, lalu `$_SESSION["user"]` diisi `id`, `nama`, `email`, `role` (tanpa password/hash).
5. Pengguna diarahkan ke `/dashboard/index`.
6. Setiap route terlindungi diperiksa oleh router melalui `Auth::requireLogin()` atau `Auth::requireRole("admin")`.
7. Logout mengosongkan session, menghapus cookie session, dan memanggil `session_destroy()`.

---

## 7. Keamanan yang Diterapkan

- Password disimpan sebagai hash, bukan teks biasa.
- Semua query yang menerima input memakai prepared statement.
- `session_start()` dipanggil paling awal di `index.php`.
- `session_regenerate_id(true)` setelah login (mencegah session fixation).
- Pesan login gagal bersifat umum (tidak membocorkan apakah email terdaftar).
- Output pengguna ditampilkan dengan `htmlspecialchars()`.
- Pemeriksaan akses dilakukan di server (router), bukan hanya dengan menyembunyikan menu.
- Role tidak dapat dipilih saat registrasi publik.

---

## 8. Akun Uji

Password tidak dicantumkan di dokumen ini.

| Email | Role | Cara membuat |
|---|---|---|
| rifki@gmail.com` | user | Daftar lewat `/auth/register` |
| rifki123@gmail.com` | admin | Daftar lewat form, lalu jalankan SQL di bawah |

---

## 9. Skenario Pengujian

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | ☐ |
| 2 | Registrasi data kosong / email tidak valid | Ditolak validasi server | ☐ |
| 3 | Password kurang dari 8 karakter | Ditolak | ☐ |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" | ☐ |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | ☐ |
| 6 | Login password salah | Ditolak dengan pesan umum | ☐ |
| 7 | Login benar | Session dibuat, dashboard terbuka | ☐ |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | ☐ |
| 9 | Refresh dashboard | Status login tetap aktif | ☐ |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | ☐ |
| 11 | Akses route tak terdaftar | Halaman 404 | ☐ |
| 12 | User biasa membuka `/admin/kelola` | 403 | ☐ |
| 13 | Admin membuka `/admin/kelola` | Halaman admin terbuka | ☐ |

_(Beri tanda ✔ pada kolom Status setelah pengujian.)_

---

| Keterangan | Gambar |
|---|---|
| Struktur direktori | ![Struktur direktori](docs/screenshots/01-struktur-direktori.png) |
| Struktur tabel `users` | ![Struktur tabel](docs/screenshots/02-struktur-tabel-users.png) |
| Halaman registrasi | ![Registrasi](docs/screenshots/03-registrasi.png) |
| Hash password di database | ![Hash password](docs/screenshots/04-hash-password.png) |
| Halaman login | ![Login](docs/screenshots/05-login.png) |
| Dashboard setelah login | ![Dashboard](docs/screenshots/06-dashboard.png) |
| Logout | ![Logout](docs/screenshots/07-logout.png) |
| Akses dashboard tanpa login | ![Tanpa login](docs/screenshots/08-akses-tanpa-login.png) |
| User biasa ke `/admin/kelola` (403) | ![403](docs/screenshots/09-role-403.png) |
| Admin ke `/admin/kelola` | ![Admin](docs/screenshots/10-role-admin.png) |

---

## 10. Kendala dan Solusi

1. **Folder hasil ekstrak bersarang.**
   Setelah file zip diekstrak, project berada di `htdocs/lab10_php_oop/lab10_php_oop_praktikum11/lab10_php_oop`, sehingga `BASE_URL` dan `RewriteBase` tidak cocok dengan lokasi file.
   *Solusi:* seluruh isi folder dipindahkan ke `htdocs/lab10_php_oop` (opsi *Replace the files in the destination*), lalu folder sisa dihapus.

2. **Kolom `password_hash` dan `role` belum ada di tabel `users`.**
   Saat dicek di phpMyAdmin, tabel hanya berisi `id`, `nama`, dan `email` karena skrip migrasi belum dijalankan, sehingga registrasi/login tidak dapat menyimpan hash.
   *Solusi:* menjalankan `database_praktikum11.sql` (perintah `ALTER TABLE`) pada tab SQL, lalu memverifikasi lewat tab Struktur.

3. **Akun lama dari Praktikum 10 tidak bisa login.**
   Baris data lama tidak memiliki `password_hash`.
   *Solusi:* data latihan lama dihapus, kemudian akun didaftarkan ulang melalui halaman registrasi.

---
