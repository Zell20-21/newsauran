# Lingkungan Operasional, Konfigurasi, dan Pengujian SAURAN

Dokumen ini memuat panduan komprehensif penyiapan lingkungan kerja lokal, konfigurasi variabel lingkungan, manajemen seeder kredensial, serta prosedur pengujian otomatis untuk platform Sistem Analisis Unggulan Ranting (SAURAN).

---

## 1. Prasyarat Sistem

Perangkat lunak pendukung minimum:

- **PHP**: Versi 8.3 atau lebih baru (dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `bcmath`, `curl`).
- **Composer**: Versi 2.x untuk manajemen dependensi PHP.
- **Node.js & npm**: Versi 20.x LTS untuk kompilasi pustaka antarmuka pengguna.
- **Basis Data Operasional**: MySQL versi 8.0 atau MariaDB versi 10.5+ untuk peladen lokal.
- **Basis Data Pengujian**: SQLite dalam memori (*in-memory*) untuk eksekusi pengujian otomatis.

---

## 2. Prosedur Pemasangan Lingkungan Lokal

Jalankan urutan perintah berikut pada terminal direktori proyek:

```bash
# 1. Unduh pustaka dependensi PHP dan pustaka antarmuka
composer install
npm install

# 2. Salin berkas konfigurasi lingkungan
cp .env.example .env

# 3. Terbitkan kunci aplikasi unik
php artisan key:generate

# 4. Jalankan migrasi tabel basis data
php artisan migrate

# 5. Bangun aset antarmuka produksi
npm run build
```

Jika menggunakan lingkungan Laragon, arahkan *virtual host* langsung ke subdirektori `public`. Pengembang juga dapat menjalankan peladen bawaan Laravel melalui perintah `php artisan serve`.

---

## 3. Konfigurasi Variabel Lingkungan (.env)

Sesuaikan parameter koneksi basis data operasional pada berkas `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sauran
DB_USERNAME=root
DB_PASSWORD=
```

---

## 4. Perilaku Seeder Basis Data

Kelas `SauranDatabaseSeeder` dirancang aman dan tidak merusak akun yang sudah ada:

- **Pada Basis Data Hasil Impor Salinan Resmi (*SQL Dump*)**:
  Jika Anda mengimpor berkas SQL resmi, basis data tersebut sudah lengkap dan Anda **tidak perlu menjalankan `db:seed`**. Namun jika seeder tetap tidak sengaja dijalankan, seeder bersifat aman dan **tidak akan pernah menimpa kata sandi akun yang sudah ada**.
- **Pada Basis Data Kosong (*Fresh Setup*)**:
  Saat pengembang tidak memiliki berkas dump SQL dan memulai dari basis data kosong, jalankan `php artisan migrate --seed`. Seeder otomatis membuat 40 kwarran, indikator, serta akun pengujian lokal bawaan (`123456`, `asesor2026`, `admin2026`).

---

## 5. Kredensial Akun Pengujian Lokal

Gunakan akun berikut untuk menguji alur kerja pada lingkungan lokal:

| Peran | Tab / Panel Login | Wilayah / Lokasi Dropdown | Nama Akun / Pilihan Ranting | Kata Sandi / PIN | Hak Akses |
|---|---|---|---|---|---|
| **Kwartir Ranting** | Tab "Kwartir Ranting" | Wilayah I (Cibinong Raya) | `Kwarran Babakan Madang` | `123456` | Pengisian evaluasi mandiri dan unggah berkas bukti |
| **Tim Penilai (Asesor)** | Tab "Tim Penilai (Asesor)" | - | `asesor_tergiat` | `asesor2026` | Verifikasi faktual dan penetapan nilai akhir |
| **Administrator** | Panel Pengelola (`/admin`) | - | `superadmin` | `admin2026` | Pengaturan instrumen, periode, dan rekapitulasi |

### Penyiapan Cepat Akun Pengujian pada Database Impor

Jika Anda baru saja mengimpor berkas SQL resmi dari Kwartir Cabang dan memerlukan akun testing yang siap pakai tanpa mengganggu akun 39 ranting lainnya, jalankan satu perintah:

```bash
php artisan sauran:dev-account
```

Perintah ini secara aman menyetel kata sandi Kwarran Babakan Madang ke `123456`, asesor `asesor_tergiat` ke `asesor2026`, dan admin `superadmin` ke `admin2026`. Akun 39 ranting lainnya tetap utuh dan terlindungi.

---

## 6. Manajemen Tembolok Aplikasi

Data publik seperti daftar 40 Kwartir Ranting, butir indikator, dan kategori bidang disimpan dalam tembolok selama 15 menit untuk memangkas waktu kueri basis data. Seeder secara otomatis membersihkan tembolok ini setelah memperbarui data induk.

Untuk membersihkan tembolok secara manual:
```bash
php artisan cache:clear
```

Dasbor privat evaluasi tidak menggunakan data tembolok publik; seluruh data penilaian selalu ditarik langsung secara konsisten dari basis data relasional.

---

## 6. Prosedur Pengujian Otomatis

Seluruh pengujian otomatis dijalankan secara terisolasi tanpa menyentuh basis data kerja MySQL:

### Isolasi Pengujian
Konfigurasi pada berkas `phpunit.xml` mengunci koneksi basis data ke SQLite dalam memori:
```xml
<env name="DB_CONNECTION" value="sqlite" force="true"/>
<env name="DB_DATABASE" value=":memory:" force="true"/>
```
Setiap pengujian menggunakan sifat (*trait*) `RefreshDatabase` yang menjalankan seeder di memori dan mengisolasi setiap kasus uji di dalam transaksi sementara yang langsung dibatalkan setelah selesai. Kredensial uji murni bernilai acak/dummy sehingga tidak membocorkan kata sandi produksi ke repositori kode.

### Menjalankan Pengujian
```bash
# Menjalankan seluruh rangkaian tes dengan tampilan ringkas
php artisan test --compact

# Menjalankan tes dengan urutan acak untuk membuktikan ketiadaan ketergantungan antar-tes
php artisan test --compact --order-by=random

# Menjalankan pengujian spesifik
php artisan test --filter=CaptchaLoginTest
```

---

## 7. Pemeriksaan Kualitas dan Keamanan Tambahan

Sebelum menyerahkan perubahan kode ke repositori, jalankan rangkaian verifikasi berikut:

```bash
# 1. Format kode otomatis sesuai standar PSR-12 / Laravel Pint
vendor/bin/pint --dirty --format agent

# 2. Audit kerentanan pustaka PHP
composer audit

# 3. Audit kerentanan pustaka JavaScript
npm audit

# 4. Validasi kompilasi aset frontend
npm run build
```
