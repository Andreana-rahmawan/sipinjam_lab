# SiPinjamLab (Sistem Informasi Peminjaman Inventaris Laboratorium)

**SiPinjamLab** adalah aplikasi web berbasis **Laravel** yang dirancang untuk membantu petugas dan asisten laboratorium dalam mengelola inventaris peralatan, memantau ketersediaan stok secara *real-time*, serta mencatat transaksi peminjaman dan pengembalian alat oleh mahasiswa/praktikan dengan akurat.

---

## Fitur Utama

- **Autentikasi Petugas Laboratorium**
  - Sistem login berbasis sesi (*session*) dengan proteksi middleware `auth` pada seluruh halaman operasional.
- **Dashboard Ringkas & Informatif**
  - Menampilkan ringkasan total jenis alat, total unit tersedia, jumlah unit yang sedang dipinjam, transaksi selesai, serta daftar transaksi terbaru dan status stok menipis.
- **Manajemen Kategori Alat (CRUD)**
  - Pengelompokan inventaris laboratorium lengkap dengan pencarian data dan proteksi penghapusan jika kategori masih memiliki alat terkait.
- **Manajemen Data Alat (CRUD)**
  - Pencatatan kode alat unik, kategori, stok total, stok tersedia, dan kondisi (`Baik` / `Rusak Ringan`).
  - Penyesuaian stok otomatis: saat alat baru ditambahkan, `stok_tersedia` otomatis sama dengan `stok_total`; saat stok total diperbarui, validasi mencegah nilai lebih kecil dari jumlah unit yang sedang dipinjam.
- **Transaksi Peminjaman & Pengembalian**
  - Dropdown peminjaman hanya menampilkan alat berstatus kondisi `Baik` dengan `stok_tersedia > 0`.
  - Validasi ketat jumlah pinjam terhadap stok tersedia dan pencatatan transaksional menggunakan `DB::transaction` untuk menjaga konsistensi stok.
  - Aksi **Kembalikan** satu klik pada peminjaman aktif yang otomatis mengisi tanggal pengembalian, mengubah status menjadi `Dikembalikan`, dan memulihkan `stok_tersedia`.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+, Laravel 13, Eloquent ORM
- **Database:** MySQL / MariaDB (mendukung SQLite untuk pengujian)
- **Frontend:** Blade Template, Bootstrap 5.3 (CDN), Bootstrap Icons (CDN), Google Fonts (Plus Jakarta Sans & Inter)
- **Pengujian:** PHPUnit

---

## Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal:

1. **Clone repositori & masuk ke direktori proyek**
   ```bash
   git clone https://github.com/Andreana-rahmawan/sipinjam_lab.git
   cd sipinjam-lab
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan konfigurasi file `.env`**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan konfigurasi database pada file `.env` (contoh untuk MySQL/Laragon):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sipinjam_lab
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan database `sipinjam_lab` sudah dibuat di server MySQL Anda. Jika belum buat maka buat dulu database kosong dengan nama `sipinjam_lab` di Laragon\xampp.

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi & Database Seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan Server Pengembangan**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

### Akun Login Default (Seeder)

- **Email:** `admin@lab.ac.id`
- **Password:** `password123`

---

## Anggota Kelompok

| No | Nama Lengkap | NIM | Peran |
|----|--------------|-----|-------|
| 1  | Andreana Rahmawan | 10124186 | [Ketua / Backend] |
| 2  | Mulla Shadra | [Isi NIM Anggota 2] | [Frontend / UI] |

