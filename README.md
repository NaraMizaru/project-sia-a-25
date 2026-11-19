# SIAK — Sistem Informasi Akuntansi Keuangan

Aplikasi web Sistem Informasi Akuntansi Keuangan sederhana berbasis **Laravel 8** dan **Bootstrap 5 (CDN)** yang dirancang sebagai template pembelajaran mata kuliah **Pemrograman Akuntansi** bagi mahasiswa Sistem Informasi Akuntansi.

## Fitur Utama

- **Autentikasi Admin** (Login & Logout)
- **Dashboard Keuangan** (Total Aset, Kewajiban, Modal, Pendapatan, Beban, Laba/Rugi, Grafik Chart.js, & Transaksi Terbaru)
- **Pengaturan Perusahaan** (Kustomisasi nama aplikasi, nama perusahaan, alamat, logo, warna tema, dan footer)
- **Daftar Akun / Chart of Accounts (COA)** (CRUD akun dengan proteksi akun yang sudah terpakai di jurnal)
- **Jurnal Umum** (Multi-baris detail transaksi dengan validasi keseimbangan Debit = Kredit)
- **Buku Besar** (Riwayat transaksi per akun beserta saldo berjalan)
- **Laporan Keuangan Otomatis**:
  - Neraca Saldo (*Trial Balance*)
  - Laporan Laba Rugi (*Income Statement*)
  - Laporan Perubahan Modal (*Statement of Owner's Equity*)
  - Neraca (*Balance Sheet*)

---

## Panduan Instalasi (Lokal Tanpa Docker — Untuk Mahasiswa)

### Prasyarat
- PHP >= 7.3 atau PHP 8.x (disarankan menggunakan XAMPP / Laragon / Herd)
- Composer
- MySQL / MariaDB

### Langkah Instalasi

1. **Clone / ekstrak project** ke folder kerja Anda, lalu masuk ke direktori project:
   ```bash
   cd project-sia-a-25
   ```

2. **Install dependency PHP dengan Composer**:
   ```bash
   composer install
   ```

3. **Salin file `.env.example` menjadi `.env`**:
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

5. **Buat database MySQL** (misalnya bernama `project_sia` melalui phpMyAdmin atau MySQL client), lalu sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=project_sia
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi dan seeder** untuk membuat tabel beserta data contoh:
   ```bash
   php artisan migrate --seed
   ```

7. **Buat symbolic link storage** agar logo perusahaan dapat ditampilkan:
   ```bash
   php artisan storage:link
   ```

8. **Jalankan server lokal Laravel**:
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

### Akun Login Default
- **Email:** `admin@siak.test`
- **Password:** `password`

---

## Panduan Menjalankan dengan Docker (Opsional / Development)

Jika menggunakan Docker Compose & `Makefile`:
```bash
make serve
make shell
# di dalam container:
php artisan migrate:fresh --seed
php artisan storage:link
```
Aplikasi dapat diakses di `http://127.0.0.1:8080` (sesuai `DOCKER_PORT` di `.env`).

---

## Struktur Utama Project (MVC)

- **Models** (`app/Models/`): `User`, `CompanySetting`, `Account`, `JournalEntry`, `JournalDetail`
- **Controllers** (`app/Http/Controllers/`):
  - `AuthController.php`
  - `DashboardController.php`
  - `AccountController.php`
  - `JournalController.php`
  - `LedgerController.php`
  - `ReportController.php`
  - `SettingController.php`
- **Views** (`resources/views/`): Menggunakan Blade + Bootstrap 5 CDN + Font Awesome CDN + Chart.js CDN.
