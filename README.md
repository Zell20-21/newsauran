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
- **Autentikasi Peran Ganda (RBAC)**:
  - **Kwartir Ranting (Mandiri)**: Akses dengan PIN resmi ranting, pengisian lembar evaluasi mandiri, dan pengunggahan berkas bukti kegiatan (Google Drive, PDF, Surat Keputusan).
  - **Tim Penilai (Asesor)**: Akses penilai resmi dengan verifikasi faktual, pemberian nilai akhir, catatan penilai (asesor note), dan fitur copy nilai mandiri.
- **Keamanan dan Resiliensi**:
  - Proteksi IDOR (Insecure Direct Object References) antar-ranting.
  - Proteksi Session Fixation dan Rate Limiting (10 percobaan per menit).
  - Sanitasi input dan parameterisasi kueri SQL penuh.
  - Sistem hybrid caching dengan fallback ketersediaan tinggi saat koneksi database terputus.

---

## Stack Teknologi

- **Backend**: Laravel 11 (PHP 8.3+)
- **Database**: MySQL 8.0 / MariaDB
- **Frontend**: Blade Components, Tailwind CSS v4, Alpine.js
- **Visualisasi Data**: Chart.js (Radar dan Bar Chart)
- **Testing Suite**: PHPUnit / Pest Test Runner (55 Feature dan Unit tests)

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
```

### 4. Kompilasi Aset dan Server Lokal
```bash
npm run build
php artisan serve
```
Akses portal melalui peramban pada `http://127.0.0.1:8000`.

---

## Pengujian Otomatis

Menjalankan seluruh 55 pengujian otomatis (backend, boundary verification, dan security boundaries):

```bash
php artisan test
```

---

## Lisensi dan Hak Cipta

Bidang Komunikasi, Media dan Teknologi Informasi bersama Komisi Evaluasi Tergiat, Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
