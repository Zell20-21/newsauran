# Setup Lingkungan Kerja & Panduan Pengujian Sistem SAURAN
> **Klasifikasi**: Internal Organisasi (Restricted / Private)  
> **Aplikasi**: SAURAN (Sistem Analisis Unggulan Ranting)  
> **Instansi**: Kwartir Cabang Gerakan Pramuka Kabupaten Bogor  

---

## 1. Prasyarat Sistem & Konfigurasi Laragon

Aplikasi SAURAN berjalan di atas stack **PHP 8.3+**, **Laravel 12**, dan database **MySQL** melalui Laragon di Windows.

### A. Konfigurasi Laragon & Apache Alias
Agar project di folder `E:\Project\newsauran` dapat diakses langsung melalui `http://localhost/newsauran` tanpa perlu virtual host DNS:

1. **File Alias Apache** (`C:\laragon\etc\apache2\alias\newsauran.conf`):
   ```apache
   Alias /newsauran "E:/Project/newsauran/public/"

   <Directory "E:/Project/newsauran/public/">
       Options Indexes FollowSymLinks MultiViews
       AllowOverride All
       Order allow,deny
       Allow from all
       Require all granted
   </Directory>
   ```
2. **Reload Apache**: Klik *Reload* pada Laragon atau restart Apache service.
3. **URL Akses**: Buka `http://localhost/newsauran` di browser.

### B. Konfigurasi PATH PHP CLI di Windows
Jika perintah `php` belum dikenali di terminal PowerShell:
```powershell
$env:Path = "C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64;" + $env:Path
php -v
```

---

## 2. Konfigurasi Lingkungan (`.env`) & Strategi Cache

### A. Pengaturan Cache File
Database warisan `saurandb` tidak memiliki tabel `cache`. Oleh karena itu, pengaturan cache Laravel wajib disetel ke driver `file`:

```env
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

> [!WARNING]
> Jangan mengubah `CACHE_STORE=database` kecuali tabel cache Laravel telah dibuat melalui migrasi resmi, karena akan memicu galat `Table 'saurandb.cache' doesn't exist`.

### B. Mekanisme Invalidation Cache Landing Page
Data master indikator (116 butir) dan kategori (5 bidang) di-cache secara permanen (`Cache::rememberForever`) untuk memastikan respon ultra-cepat (< 1 ms).

Jika admin mengubah master data di phpMyAdmin, jalankan invalidasi cache melalui salah satu cara berikut:
1. **Via Tinker / Controller**:
   ```php
   \App\Support\SauranData::clearLandingCache();
   ```
2. **Via Artisan Terminal**:
   ```powershell
   php artisan cache:clear
   ```

---

## 3. Eksekusi Pengujian Otomatis (*Test Suite & Acceptance UAT*)

Seluruh logika bisnis dilindungi oleh pengujian regresi otomatis (*Regression & Acceptance Tests*).

### A. Menjalankan Seluruh Test Suite
Gunakan binary PHP 8.3 Laragon:
```powershell
C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe artisan test
```

### B. Cakupan Test Suite (45 Skenario, 611 Assertions)
1. **`tests/Feature/LandingPageTest.php`**:
   - Memverifikasi render halaman utama, komponen live marquee, drawer instrumen, dan modal login peran ganda.
   - Menguji validasi form login dalam Bahasa Indonesia.
   - Menguji keandalan fallback data statis jika MySQL offline.
2. **`tests/Feature/DeskTest.php`**:
   - Menguji otentikasi login Kwartir Ranting via PIN dan Tim Penilai via akun asesor.
   - Menguji proteksi IDOR: pembatasan kwarran hanya boleh mengedit datanya sendiri.
   - Menguji penyimpanan nilai dan tautan dokumen eviden.
3. **`tests/Feature/SauranUatTest.php` (16 Skenario End-to-End Acceptance)**:
   - **UAT-01 s.d. UAT-04**: Alur Publik (Landing page, drawer butir indikator, responsivitas mobile).
   - **UAT-05 s.d. UAT-08**: Alur Pengurus Ranting (Login PIN, input evaluasi mandiri, submit tautan eviden, isolasi kwarran).
   - **UAT-09 s.d. UAT-12**: Alur Tim Penilai (Login Asesor, switching 40 kwarran, verifikasi skor akhir).
   - **UAT-13 s.d. UAT-16**: Alur Keamanan & Fault Tolerance (SQLi mitigation, rate limiting login, toleransi offline DB).

---

## 4. Panduan Kompilasi Aset Frontend (Vite & Tailwind CSS v4)

Jika melakukan perubahan tampilan pada template Blade (`resources/views/`):
```powershell
npm run build
```
Perintah ini mengompilasi utility class Tailwind ke dalam file bundle produksi `public/build/assets/` secara otomatis.

