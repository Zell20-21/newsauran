# Pemasangan Lingkungan Kerja & Prosedur Pengujian SAURAN

Dokumen ini memuat panduan bagi pengembang untuk menjalankan aplikasi pada lingkungan lokal serta tata cara eksekusi pengujian otomatis.

---

## 1. Kebutuhan Sistem & Konfigurasi Peladen Lokal

Aplikasi SAURAN membutuhkan lingkungan kerja berbasis **PHP 8.3 ke atas**, kerangka kerja **Laravel 12**, dan peladen basis data **MySQL**.

### A. Pengaturan Jalur Akses pada Laragon
Agar proyek di direktori `E:\Project\newsauran` dapat dibuka langsung melalui alamat `http://localhost/newsauran`:

1. Buat atau perbarui berkas alias Apache pada `C:\laragon\etc\apache2\alias\newsauran.conf`:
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
2. Muat ulang (*reload*) peladen Apache melalui menu Laragon.
3. Buka alamat `http://localhost/newsauran` pada peramban web.

### B. Pengaturan Variabel Lingkungan PHP CLI di Windows
Jika perintah `php` belum terdeteksi pada terminal PowerShell, tambahkan jalur biner PHP Laragon:
```powershell
$env:Path = "C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64;" + $env:Path
php -v
```

---

## 2. Pengaturan Berkas Lingkungan (`.env`) & Tembolok

### A. Driver Tembolok Berkas
Basis data bawaan `saurandb` tidak menyediakan tabel khusus tembolok. Oleh sebab itu, mekanisme penyimpanan tembolok dan sesi diatur menggunakan penyimpanan berkas (*file storage*):

```env
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

> [!CAUTION]
> Hindari mengubah pengaturan menjadi `CACHE_STORE=database`, karena akan memunculkan galat ketiadaan tabel tembolok pada MySQL.

### B. Pembersihan Tembolok Data Indikator
Daftar 116 butir indikator dan 5 bidang disimpan di dalam tembolok agar pemuatan halaman utama berlangsung seketika.

Apabila terjadi perubahan data master pada basis data MySQL, bersihkan tembolok melalui perintah:
```powershell
php artisan cache:clear
```
Atau melalui fungsi pembantu:
```php
\App\Support\SauranData::clearLandingCache();
```

---

## 3. Prosedur Pengujian Otomatis

Seluruh fungsionalitas dan keamanan sistem diuji melalui 45 skenario pengujian otomatis.

### A. Menjalankan Pengujian
Gunakan biner PHP Laragon di direktori proyek:
```powershell
C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe artisan test
```

### B. Rincian Berkas Pengujian
1. **`tests/Feature/LandingPageTest.php`**:
   - Memastikan pemuatan halaman depan, tampilan butir instrumen, dan modal login.
   - Memastikan pesan validasi formulir berbahasa Indonesia yang benar.
   - Menguji ketersediaan data cadangan ketika koneksi basis data terputus.
2. **`tests/Feature/DeskTest.php`**:
   - Menguji proses masuk Kwartir Ranting dengan PIN dan Tim Penilai dengan akun asesor.
   - Menguji pencegahan manipulasi data antar-ranting.
   - Menguji penyimpanan angka capaian dan tautan dokumen bukti kegiatan.
3. **`tests/Feature/SauranUatTest.php` (16 Skenario Pengujian Alur Lengkap)**:
   - Skenario alur publik (informasi instrumen dan kesesuaian tampilan pada layar ponsel).
   - Skenario alur Pengurus Ranting (pengisian nilai mandiri dan pengiriman tautan bukti).
   - Skenario alur Tim Penilai (penilaian verifikasi dan peninjauan 40 kwartir ranting).
   - Skenario ketahanan sistem (pencegahan injeksi SQL, pembatasan laju masuk, dan pemulihan galat).

---

## 4. Kompilasi Aset Antarmuka

Jika Anda melakukan perubahan kode tata letak atau gaya antarmuka pada berkas Blade (`resources/views/`):
```powershell
npm run build
```
Perintah ini akan menyusun seluruh kelas gaya antarmuka ke dalam berkas siap pakai di direktori `public/build/assets/`.
