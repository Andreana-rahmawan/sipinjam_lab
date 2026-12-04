# SiPinjamLab (Sistem Informasi Peminjaman Inventaris Laboratorium)

**SiPinjamLab** adalah aplikasi web berbasis Laravel 13 yang dirancang untuk membantu petugas dan asisten laboratorium dalam mengelola inventaris peralatan, memantau ketersediaan stok secara *real-time*, serta mencatat transaksi peminjaman dan pengembalian alat oleh mahasiswa/praktikan secara akurat.

---

## Anggota Kelompok

| No | Nama Lengkap | NIM | Kelas |
| :--- | :--- | :--- | :--- |
| 1 | Andreana rahmawan | 10124186 | IF 5 |
| 2 | Mulla Shadra | 10124179 | IF 5 |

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

Pastikan lingkungan lokal Anda telah memenuhi spesifikasi berikut sebelum memulai instalasi:
- **PHP >= 8.3** dengan ekstensi standar aktif (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- **Composer** (versi 2.x)
- **MySQL / MariaDB**
- **Git**

**Belum terinstal PHP 8.3?** Pilih salah satu metode instalasi berikut (ekstensi Laravel otomatis aktif tanpa perlu mengedit `php.ini` dari awal):

1. **Menggunakan Laragon (Paling Direkomendasikan):**
   - Jika belum memiliki Laragon, unduh dan instal **Laragon Full** dari situs resmi [laragon.org](https://laragon.org/download/).
   - Jika sudah terinstal Laragon tetapi versi PHP-nya masih di bawah 8.3:
     1. Unduh arsip **PHP 8.3 (VS16 x64 Thread Safe)** dalam format `.zip` dari [windows.php.net/download](https://windows.php.net/download/).
     2. Ekstrak folder ZIP tersebut ke direktori baru di dalam `C:\laragon\bin\php\` (contoh: `C:\laragon\bin\php\php-8.3.x-Win32-vs16-x64`).
     3. Buka aplikasi Laragon, klik **Menu (ikon gerigi)** -> **PHP** -> **Version**, lalu pilih versi **php-8.3.x** yang baru diekstrak.
     4. Klik tombol **Terminal** pada Laragon dan ketik `php -v` untuk memastikan versi sudah berubah menjadi **PHP 8.3.x**.

2. **Menggunakan XAMPP:**
   - **Opsi A (Instal XAMPP Baru):** Unduh installer **XAMPP dengan PHP 8.3+** dari [apachefriends.org](https://www.apachefriends.org/download.html), lalu instal ke folder baru (misalnya `C:\xampp83` atau `D:\xampp83`) agar tidak menimpa XAMPP lama.
   - **Opsi B (Menambahkan PHP 8.3 ke XAMPP Lama):**
     1. Unduh arsip **PHP 8.3 (VS16 x64 Thread Safe)** dalam format `.zip` dari [windows.php.net/download](https://windows.php.net/download/).
     2. Ekstrak seluruh isi ZIP ke folder baru di dalam direktori XAMPP, misalnya `C:\xampp\php83` (atau `D:\xampp\php83`).
     3. Salin file `php.ini` dari folder `php` lama (`C:\xampp\php\php.ini`) ke dalam folder `php83` baru (`C:\xampp\php83\php.ini`).
     4. Buka `php.ini` yang baru disalin, cari baris `extension_dir =`, dan ubah lokasinya mengarah ke folder `ext` yang baru (contoh: `extension_dir = "C:\xampp\php83\ext"`).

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
> Hal ini terjadi apabila komputer memiliki lebih dari satu versi PHP (misalnya XAMPP PHP 8.2 lama dan Laragon/XAMPP PHP 8.3) sehingga terminal tetap memprioritaskan PHP 8.2.
> - **Pengguna Laragon:**
>   1. Gunakan tombol **Terminal** langsung dari aplikasi Laragon, **atau**
>   2. Jika menggunakan CMD/Terminal VS Code dan versi PHP masih terdeteksi 8.2 meskipun di menu Laragon sudah dipilih 8.3, jalankan perintah otomatis berikut di Command Prompt (CMD) untuk mengarahkan terminal ke PHP 8.3 milik Laragon:
>      `for /f "delims=" %i in ('dir /s /b "C:\laragon\bin\php\php-8.3*\php.exe"') do set PATH=%~dpi;%PATH%`
> - **Pengguna XAMPP (Multi-PHP / Multi-XAMPP di Windows):**
>   Arahkan sesi terminal ke folder PHP 8.3 yang baru (sesuaikan drive `C:` atau `D:` dan nama foldernya):
>   `set PATH=C:\xampp\php83;%PATH%` *(atau `set PATH=C:\xampp83\php;%PATH%`)*
>
> *Setelah mengarahkan PATH, cek kembali dengan `php -v` (pastikan tampil `PHP 8.3.x`), lalu lanjutkan menjalankan `composer install`.*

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
- **WAJIB:** Nyalakan layanan **MySQL** melalui **Laragon** (**Start All**) atau **XAMPP Control Panel** (**Start** pada MySQL), lalu buka **phpMyAdmin** / HeidiSQL dan buat database kosong baru bernama **`sipinjam_lab`**.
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


## Kontribusi

| Bidang | Andreana rahmawan | Mulla Shadra |
|---|---|---|
| Autentikasi & Layout | `AuthController`, middleware `auth`, proteksi rute, dan sesi login/logout | Layout utama (`layouts/app.blade.php`), navigasi/sidebar, dan tampilan `auth/login` |
| Database & Seeder | Skema ERD, migrasi 3 tabel, relasi model Eloquent, dan `DatabaseSeeder` | Verifikasi integritas relasi tabel dan pengujian data awal melalui antarmuka |
| Logika Backend | `PeminjamanController`: filter alat kondisi Baik, pemotongan stok saat pinjam dengan `DB::transaction`, dan pemulihan stok saat kembali | `KategoriAlatController`, `AlatController`, `DashboardController`: proteksi hapus kategori, validasi stok total vs stok dipinjam, dan kueri statistik |
| Tampilan (Blade/ Bootstrap) | View `peminjaman/*`: form transaksi dan daftar status pengembalian | View `dashboard`, `kategori/*`, dan `alat/*`: monitoring stok menipis dan manajemen master alat |
| Dokumentasi & Pengujian | Panduan instalasi (`README.md`), `.env.example` & zona waktu, dan penjelasan arsitektur | Pengujian fungsional (PHPUnit & black-box), pengambilan screenshot, dan penyusunan laporan |
