# GameRent — Sistem Rental Akun Game

## 1. Nama Kelompok
Kelompok 1 — Pemrograman Web & Sistem Informasi

## 2. Nama Team
Team Alpha GameRent:
- Lead Developer: Fullstack Engineer
- Backend & Database Architect: System Engineer
- UI/UX & Frontend Designer: Creative Designer

## 3. Nama Project
GameRent — Sistem Rental Akun Game

## 4. Deskripsi Project
**GameRent** adalah platform berbasis web yang dirancang khusus untuk mengelola sistem penyewaan (*rental*) akun game antar penyedia (Admin) dan anggota (*User/Member*). Website ini memberikan solusi efisien, terstruktur, aman, dan mudah digunakan dalam penyewaan berbagai jenis akun game (seperti Mobile Legends, Free Fire, Valorant, GTA V, PUBG Mobile, Genshin Impact, dll).

Sistem ini menerapkan batasan rental maksimal **2 akun aktif secara bersamaan** untuk setiap anggota, durasi rental maksimal **5 hari**, serta perhitungan denda otomatis jika pengembalian mengalami keterlambatan. Proses pengembalian akun diproses secara eksklusif oleh **Admin** untuk menjaga keamanan data akses akun game.

---

## 5. List Fitur

### 🔐 Authentication & Keamanan
- **Authentication System**: Mandatory login sebelum mengakses fitur utama.
- **Password Hashing**: Menggunakan `password_hash()` BCRYPT.
- **CSRF Protection**: Token anti-CSRF pada seluruh formulir transaksi.
- **SQL Injection Prevention**: Menggunakan Prepared Statements PDO secara menyeluruh.
- **XSS Escaping**: Sanitasi `htmlspecialchars()` pada seluruh output HTML.
- **Role-Based Access Control**: Middleware otorisasi memisahkan hak akses Admin dan User.

### 👤 Profile User (1:1 Relation)
- Setiap user memiliki tepat 1 profile (`user_id`, `full_name`, `phone`, `address`, `avatar`).
- User dapat melihat dan mengedit profil pribadi miliknya sendiri.
- User tidak dapat melihat/mengubah profil user lain.

### 🎮 Manajemen Akun Game / Unit (CRUD Admin)
- Admin dapat Create, Read, Update, dan Delete akun game.
- **Kode Unit Unik Constraint**: Setiap unit akun game wajib memiliki `kode_unit` yang unik (contoh: `ML-001`, `ML-002`, `FF-001`). Nama game boleh sama.
- Multi-Kategori: Satu akun game dapat dikaitkan dengan lebih dari satu kategori (relasi Many-to-Many).
- Soft Delete: Menghapus akun yang memiliki riwayat rental menggunakan soft delete agar integritas transaksi histori tetap aman.

### 🏷️ Manajemen Kategori (CRUD Admin)
- Admin dapat mengelola kategori game (MOBA, RPG, FPS, Adventure, Strategy, Premium, Rare Account).
- Validasi nama kategori unik.

### 👥 Manajemen Anggota / User (CRUD Admin)
- Admin dapat mengelola data seluruh anggota terdaftar.
- Menampilkan status rental aktif per anggota.

### 🔍 Pencarian & Katalog Akun Game
- User dapat mencari akun game berdasarkan nama game/akun dengan pencarian parsial (*partial matching* `LIKE %keyword%`).
- Filter berdasarkan kategori game.
- Pagination data catalog.

### 🚀 Rental Akun Game & Aturan Sistem
- User yang terdaftar sebagai anggota dapat merental akun game yang berstatus `available`.
- Input tanggal mulai dan rencana tanggal pengembalian.
- **Maksimal 2 Rental Aktif**: Validasi ketat membatasi user maksimal 2 rental aktif bersamaan. Jika limit tercapai, sistem menampilkan error: *"Anda sudah memiliki maksimal 2 rental aktif. Silakan kembalikan salah satu akun terlebih dahulu."*
- **Maksimal Durasi 5 Hari**: Validasi batas lama sewa maksimal 5 hari.

### 🔄 Pengembalian Akun & Perhitungan Denda (Oleh Admin)
- Pengembalian diproses eksklusif oleh Admin (User tidak dapat mengembalikan langsung).
- Admin menginput tanggal pengembalian aktual.
- System secara otomatis menghitung keterlambatan (jika tanggal kembali > tanggal jatuh tempo) dan mengalikan dengan konfigurasi denda (`Rp 10.000 / hari`).
- Status akun otomatis kembali menjadi `available` setelah dikembalikan.

### 📊 Dashboard & Statistik
- **Dashboard Admin**: Menampilkan card statistik (Total Anggota, Total Akun, Total Kategori, Total Rental Aktif, Total Selesai, Total Terlambat, Total Denda) dan tabel transaksi rental terbaru.
- **Dashboard User**: Menampilkan nama user, jumlah rental aktif (contoh: `1 / 2`), sisa slot rental (contoh: `1`), daftar akun yang sedang dirental, tanggal jatuh tempo, dan informasi denda.

### 🖨️ Cetak Riwayat Rental
- Halaman khusus laporan riwayat rental anggota bagi Admin.
- Dilengkapi filter berdasarkan anggota, status rental, dan pencarian kata kunci.
- Layout pencetakan khusus dengan tombol **Cetak Riwayat** (`window.print()` & CSS `@media print`).

---

## 6. Database Schema

Berikut adalah skema relasi database (ER Diagram) Sistem Rental Akun Game:

![Database Schema](docs/database-schema.png)

*File gambar tersimpan di:* `docs/database-schema.png`

---

## 7. Demo Website

## Screen Recording Demo

[Klik untuk melihat demo website](docs/demo/demo-info.md)

*Catatan: Dokumentasi dan rekaman layar demo disimpan pada folder `docs/demo/`.*

---

## 8. Panduan Menjalankan Project

1. Pastikan **PHP 8.0+** sudah terinstall.
2. Jalankan migrasi dan seeder database SQLite:
   ```bash
   php database/migrate.php
   php database/seed.php
   ```
3. Jalankan web server lokal PHP:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Buka browser dan akses: `http://localhost:8000`

### Akun Testing Demo:
- **Admin**: `admin@example.com` | Password: `password`
- **User 1 (Budi)**: `budi@example.com` | Password: `password`
- **User 2 (Siti)**: `siti@example.com` | Password: `password`
- **User 3 (Andi)**: `andi@example.com` | Password: `password`
