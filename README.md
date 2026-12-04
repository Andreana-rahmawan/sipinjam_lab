# SiPinjamLab (Sistem Informasi Peminjaman Inventaris Laboratorium)

**SiPinjamLab** adalah aplikasi web berbasis Laravel 13 yang dirancang untuk membantu petugas dan asisten laboratorium dalam mengelola inventaris peralatan, memantau ketersediaan stok secara *real-time*, serta mencatat transaksi peminjaman dan pengembalian alat oleh mahasiswa/praktikan secara akurat.

---

## Anggota Kelompok

| No | Nama Lengkap | NIM | Kelas |
| :--- | :--- | :--- | :--- |
| 1 | [Isi Nama Anggota 1] | [Isi NIM 1] | [Isi Kelas] |
| 2 | [Isi Nama Anggota 2] | [Isi NIM 2] | [Isi Kelas] |

---

## Fitur Utama

- **Autentikasi Petugas Laboratorium**
  - Sistem login berbasis sesi (*session*) dengan proteksi middleware `auth` pada seluruh halaman operasional.
- **Dashboard Ringkas & Informatif**
  - Menampilkan ringkasan total jenis alat, total unit tersedia, jumlah unit yang sedang dipinjam, transaksi selesai, serta daftar transaksi terbaru dan status stok menipis.
- **Manajemen Kategori Alat (CRUD)**
  - Pengelompokan inventaris laboratorium lengkap dengan pencarian data dan proteksi penghapusan apabila kategori masih memiliki alat terkait.
- **Manajemen Data Alat (CRUD)**
  - Pencatatan kode alat unik, kategori, stok total, stok tersedia, dan kondisi (`Baik` / `Rusak Ringan`).
  - Penyesuaian stok otomatis: saat alat baru ditambahkan, `stok_tersedia` otomatis sama dengan `stok_total`; saat `stok_total` diperbarui, validasi mencegah nilai lebih kecil dari jumlah unit yang sedang dipinjam.
- **Transaksi Peminjaman & Pengembalian**
  - Dropdown peminjaman hanya menampilkan alat berstatus kondisi `Baik` dengan `stok_tersedia > 0`.
  - Validasi ketat jumlah pinjam terhadap stok tersedia serta pencatatan transaksional menggunakan `DB::transaction` untuk menjaga konsistensi stok.
  - Aksi **Kembalikan** satu klik pada peminjaman aktif yang otomatis mengisi tanggal pengembalian, mengubah status menjadi `Dikembalikan`, dan memulihkan `stok_tersedia`.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+, Laravel 13, Eloquent ORM
- **Database:** MySQL / MariaDB (mendukung SQLite untuk pengujian)
- **Frontend:** Blade Template, Bootstrap 5.3 (CDN), Bootstrap Icons (CDN), Google Fonts (Plus Jakarta Sans & Inter)
- **Pengujian:** PHPUnit

---

## Persyaratan Sistem (Wajib Diperhatikan)

> **PENTING:** Aplikasi ini dibangun menggunakan **Laravel 13** yang secara mutlak **mewajibkan PHP versi 8.3 atau lebih baru (`PHP >= 8.3`)**. Instalasi (`composer install`) akan gagal apabila dijalankan menggunakan PHP 8.2 ke bawah.

Pastikan lingkungan lokal Anda (baik menggunakan **Laragon** maupun **XAMPP**) telah memenuhi spesifikasi berikut sebelum memulai instalasi:
- **PHP >= 8.3** (ekstensi standar Laravel aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- **Composer** (versi 2.x)
- **MySQL / MariaDB**
- **Git**

**Belum terinstal PHP 8.3 di Windows?** Anda dapat menginstalnya langsung melalui Terminal VS Code / Command Prompt dengan perintah:
`winget install PHP.PHP.8.3` *(tutup dan buka kembali terminal setelah instalasi selesai, lalu cek dengan `php -v`)*.

---

## Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah berikut secara berurutan dari awal hingga akhir:

### 1. Clone Repositori & Masuk ke Direktori Proyek
Buka terminal (Terminal Laragon, Command Prompt, PowerShell, atau Git Bash), lalu jalankan:
- `git clone https://github.com/Andreana-rahmawan/sipinjam_lab.git`
- `cd sipinjam_lab`

### 2. Install Dependensi PHP (Composer)
Jalankan perintah berikut untuk mengunduh seluruh library Laravel yang dibutuhkan:
- `composer install`

> **Catatan jika muncul error versi PHP (`Your lock file does not contain a compatible set of packages` / terdeteksi PHP 8.2):**
> Hal ini terjadi apabila komputer memiliki lebih dari satu versi PHP (misalnya XAMPP PHP 8.2 dan Laragon/Winget PHP 8.3) sehingga terminal tetap memprioritaskan PHP 8.2.
> - **Pengguna Laragon:**
>   1. Buka terminal langsung dari tombol **Terminal** di aplikasi Laragon (bukan CMD biasa), **atau**
>   2. Jika menggunakan CMD/Terminal VS Code dan versi PHP masih terdeteksi 8.2 meskipun di menu Laragon sudah dipilih 8.3, jalankan perintah otomatis berikut di Command Prompt (CMD) untuk mengarahkan terminal ke PHP 8.3 milik Laragon:
>      `for /f "delims=" %i in ('dir /s /b "C:\laragon\bin\php\php-8.3*\php.exe"') do set PATH=%~dpi;%PATH%`
> - **Pengguna XAMPP / Multi-PHP di Windows (Setelah install PHP 8.3 via `winget`):**
>   Jalankan perintah otomatis berikut di Command Prompt (CMD) agar terminal langsung menggunakan PHP 8.3 tanpa perlu mencari lokasi foldernya secara manual:
>   `for /f "delims=" %i in ('dir /s /b "%LOCALAPPDATA%\Microsoft\WinGet\Packages\*php.exe"') do set PATH=%~dpi;%PATH%`
>
> *Setelah menjalankan salah satu perintah di atas, verifikasi dengan mengetik `php -v` (pastikan tampil `PHP 8.3.x`), lalu lanjutkan menjalankan `composer install`.*

### 3. Salin dan Konfigurasi File Environment (`.env`)
Salin file `.env.example` menjadi `.env` sesuai terminal yang Anda gunakan:
- **Command Prompt (CMD) Windows:** `copy .env.example .env`
- **PowerShell, Git Bash, Terminal Laragon, Linux, atau macOS:** `cp .env.example .env`

Buka file `.env` yang baru dibuat dan pastikan konfigurasi database sesuai dengan pengaturan MySQL di Laragon/XAMPP Anda:
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=sipinjam_lab`
- `DB_USERNAME=root`
- `DB_PASSWORD=`

### 4. Generate Application Key
- `php artisan key:generate`

### 5. Buat Database & Jalankan Migrasi Seeder
- Nyalakan layanan **MySQL** melalui **Laragon** (**Start All**) atau **XAMPP Control Panel** (**Start** pada MySQL).
- Buka **phpMyAdmin** / HeidiSQL, lalu buat database kosong baru bernama **`sipinjam_lab`**.
- Kembali ke terminal dan jalankan perintah berikut untuk membuat tabel sekaligus mengisi data awal:
  `php artisan migrate --seed`

### 6. Jalankan Server Pengembangan
- `php artisan serve`
- Buka browser dan akses aplikasi pada alamat: **`http://127.0.0.1:8000`**

---

## Akun Login Default (Hasil Seeder)

Gunakan akun berikut untuk masuk ke dalam sistem setelah menjalankan `php artisan migrate --seed`:

- **Email:** `admin@lab.ac.id`
- **Password:** `password123`
