# Pemasangan Lingkungan Kerja & Prosedur Pengujian SAURAN

Dokumen ini memuat panduan bagi pengembang untuk menjalankan aplikasi pada lingkungan lokal serta tata cara eksekusi pengujian otomatis.

---

## 1. Kebutuhan Sistem & Menjalankan Aplikasi

Aplikasi SAURAN membutuhkan lingkungan kerja berikut:
* **PHP 8.3** atau versi yang lebih baru (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
* **Composer** (pengelola dependensi PHP)
* **Node.js & NPM** (pengelola aset antarmuka)
* Peladen basis data **MySQL**

### A. Persiapan Lingkungan Awal
1. Salin berkas konfigurasi lingkungan dan buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
2. Pasang dependensi pustaka:
   ```bash
   composer install
   npm install
   ```
3. Pastikan basis data MySQL telah terhubung sesuai kredensial pada berkas `.env`.

### B. Menjalankan Peladen Lokal
Jalankan peladen bawaan Laravel:
```bash
php artisan serve
```
Aplikasi dapat diakses melalui alamat `http://localhost:8000` pada peramban web. Jika menggunakan peladen web lokal lain (seperti Apache atau Nginx), arahkan direktori akar *VirtualHost* atau alias ke direktori `public/`.

---

## 2. Pengaturan Berkas Lingkungan (`.env`)

### A. Driver
Basis data bawaan `saurandb` tidak menyediakan tabel khusus tembolok. Oleh sebab itu, mekanisme penyimpanan tembolok dan sesi diatur menggunakan penyimpanan berkas (*file storage*):

```env
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

> [!CAUTION]
> Hindari mengubah pengaturan menjadi `CACHE_STORE=database`, karena akan memunculkan galat ketiadaan tabel tembolok pada MySQL.

### B. Data Indikator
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
Jalankan pengujian melalui antarmuka baris perintah (*CLI*):
```bash
php artisan test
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
