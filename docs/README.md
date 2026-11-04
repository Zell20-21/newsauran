# Dokumentasi Teknis Sistem SAURAN

Sistem Analisis Unggulan Ranting (SAURAN) adalah aplikasi evaluasi dan penilaian Kwartir Ranting Tergiat di lingkungan Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.

Dokumentasi ini memuat panduan teknis bagi pengelola dan pengembang sistem, mencakup struktur data, mekanisme autentikasi, konfigurasi peladen lokal, serta pengujian sistem.

---

## Daftar Dokumen

1. [**Arsitektur & Skema Basis Data**](01-arsitektur/skema-database-dan-alur-auth.md)  
   Struktur tabel basis data `saurandb`, relasi instrumen dan penilaian, mekanisme autentikasi peran ganda (Pengurus Ranting dan Tim Penilai), serta pembatasan hak akses data.

2. [**Pemasangan & Pengujian Sistem**](02-operasional/setup-lingkungan-dan-pengujian.md)  
   Panduan pemasangan lingkungan kerja lokal melalui Laragon, konfigurasi tembolok (*cache*), kompilasi aset antarmuka, dan prosedur pengujian otomatis seluruh skenario aplikasi.
