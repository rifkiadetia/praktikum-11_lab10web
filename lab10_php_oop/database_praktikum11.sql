USE latihan_oop;

-- Tabel users dari Praktikum 10 sudah memiliki email UNIQUE.
-- Jika tabel users masih KOSONG, langsung jalankan:
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Jika tabel users SUDAH berisi data (migrasi bertahap), pakai ini sebagai ganti:
--   ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL,
--                     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
--   -- isi password_hash akun lama dengan HASH (bukan teks biasa), mis. hasil password_hash() PHP
--   ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pengayaan: jadikan akun uji sebagai admin SETELAH registrasi lewat form
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
