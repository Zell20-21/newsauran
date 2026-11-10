# Dokumentasi Teknis Sistem SAURAN

Sistem Analisis Unggulan Ranting (SAURAN) adalah aplikasi evaluasi dan penilaian Kwartir Ranting Tergiat di lingkungan Kwartir Cabang Gerakan Pramuka Kabupaten Bogor berbasis Petunjuk Penyelenggaraan Kwartir dan Gugus Depan Tergiat (PETIKK).

Dokumentasi ini memuat panduan teknis operasional dan arsitektur bagi pengembang dan pengelola sistem, mencakup struktur data, mekanisme autentikasi dan enkripsi, konfigurasi peladen lokal, serta pengujian sistem.

---

## Daftar Dokumen Panduan

1. [**Arsitektur, Skema Data, dan Autentikasi**](01-arsitektur/skema-database-dan-alur-auth.md)  
   Struktur lapisan aplikasi, model tiga peran pengguna (Kwartir Ranting, Tim Penilai Asesor, dan Administrator), skema relasional tabel, standar enkripsi kata sandi (Bcrypt dan migrasi otomatis hash warisan MD5), serta pertahanan sesi dan validasi Captcha sekali pakai.

2. [**Lingkungan Operasional, Konfigurasi, dan Pengujian**](02-operasional/setup-lingkungan-dan-pengujian.md)  
   Panduan penyiapan lingkungan lokal, konfigurasi variabel lingkungan `.env`, perilaku non-destruktif seeder terhadap basis data hasil salinan data (*SQL dump*), manajemen tembolok, isolasi pengujian otomatis SQLite dalam memori, serta audit kepatuhan kode.
