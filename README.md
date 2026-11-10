# SAURAN (Sistem Analisis Unggulan Ranting)

Kwartir Cabang Gerakan Pramuka Kabupaten Bogor  
Program Hebat 2030 (PH-2530) · Tagline: "Ngukur Prestasi, Nguatkeun Kolaborasi"

SAURAN adalah platform evaluasi dan penilaian terpadu Kwartir Ranting Tergiat se-Kabupaten Bogor berbasis instrumen resmi Petunjuk Penyelenggaraan Kwartir dan Gugus Depan Tergiat (PETIKK). Sistem ini memfasilitasi 40 Kwartir Ranting dalam melakukan evaluasi mandiri dan mengunggah berkas bukti fisik (eviden) secara digital untuk diverifikasi oleh Komisi Evaluasi Tergiat (KET) Kwarcab Bogor.

---

## Fitur Utama

- **Evaluasi 5 Bidang Penilaian PETIKK**:
  1. Bidang Organisasi (Bobot 10%)
  2. Bidang Keuangan, Administrasi dan Sarana (Bobot 10%)
  3. Bidang Humas dan Pengabdian Masyarakat (Bobot 10%)
  4. Bidang Kegiatan Kepramukaan dan Satuan Karya (Bobot 15%)
  5. Bidang Pendidikan, Pelatihan dan Penelitian (Bobot 15%)
- **116 Butir Indikator Fisik**: Lembar periksa eviden lengkap dengan bobot persentase dan format dokumen pendukung resmi.
- **Autentikasi dan Kontrol Akses Tiga Peran**:
  - **Kwartir Ranting (Mandiri)**: Akses menggunakan PIN resmi ranting, pengisian lembar evaluasi mandiri, dan pengunggahan tautan berkas bukti fisik kegiatan.
  - **Tim Penilai (Asesor)**: Akses tim penilai resmi dengan verifikasi faktual, penetapan skor akhir, dan pencatatan hasil telaah eviden.
  - **Administrator (Pengelola)**: Akses panel pengelola untuk pengaturan periode aktif, instrumen indikator, bobot bidang, dan monitoring berkas.
- **Keamanan dan Resiliensi**:
  - Proteksi IDOR (*Insecure Direct Object References*) antar-ranting berbasis sesi terverifikasi.
  - Enkripsi kata sandi modern (Bcrypt) dan migrasi otomatis kata sandi warisan (MD5).
  - Proteksi tantangan Captcha sekali pakai dan pencegahan fiksasi sesi (*session fixation*).
  - Pembatasan laju permintaan (*rate limiting* 10 percobaan per menit).
  - Transaksi atomik dan batasan unik komposit untuk mencegah penilaian ganda.
  - Dasbor privat gagal aman (*fail-safe*) ketika basis data tidak tersedia.

---

## Tumpukan Teknologi

- **Backend**: Laravel 13 (PHP 8.3+)
- **Basis Data**: MySQL 8.0 / MariaDB
- **Frontend**: Blade Components, Tailwind CSS v4, Alpine.js
- **Visualisasi Data**: Chart.js
- **Pengujian**: PHPUnit 12 (99 pengujian fitur dan unit)

---

## Panduan Instalasi Lokal

### 1. Kebutuhan Sistem
- PHP >= 8.3 dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`
- Composer >= 2.6
- Node.js >= 20.x dan npm

### 2. Kloning dan Pengaturan Dependensi
```bash
git clone <repository_url> newsauran
cd newsauran

composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan kredensial database pada file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saurandb
DB_USERNAME=root
DB_PASSWORD=

# Kredensial opsional untuk akun baru pada database kosong:
# SAURAN_SEED_KWARRAN_PASSWORD=123456
# SAURAN_SEED_ASESOR_PASSWORD=asesor2026
# SAURAN_SEED_ADMIN_PASSWORD=admin2026
```

### 4. Penyiapan Basis Data

Pilih salah satu metode penyiapan sesuai ketersediaan data:

- **Opsi A — Menggunakan Salinan Data Resmi (*SQL Dump*)**:
  1. Impor berkas SQL resmi Kwartir Cabang ke dalam basis data MySQL Anda.
  2. Jalankan migrasi untuk menambahkan indeks keamanan terbaru:
     ```bash
     php artisan migrate
     ```
  3. Sinkronkan instrumen indikator evaluasi terbaru:
     ```bash
     php artisan db:seed
     ```
     > **Catatan:** Seeder bersifat non-destruktif. Kata sandi asli Kwartir Ranting dari berkas SQL **tidak akan tertimpa**.

- **Opsi B — Pemasangan dari Basis Data Kosong**:
  Jalankan migrasi sekaligus seeder untuk membuat tabel dan data awal:
  ```bash
  php artisan migrate --seed
  ```
  > Akun ranting, penilai, dan admin akan dibuat dengan kata sandi bawaan lokal.

### 5. Kompilasi Aset dan Server Lokal
```bash
npm run build
php artisan serve
```
Akses portal melalui peramban pada `http://127.0.0.1:8000`.

---

## Pengujian Otomatis

Menjalankan seluruh 99 pengujian otomatis pada SQLite dalam memori:

```bash
php artisan test --compact
```

---

## Lisensi dan Hak Cipta

Bidang Komunikasi, Media dan Teknologi Informasi bersama Komisi Evaluasi Tergiat, Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
