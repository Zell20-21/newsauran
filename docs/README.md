# Dokumentasi Sistem Internal SAURAN
> **Sistem Analisis Unggulan Ranting (SAURAN)**  
> Kwartir Cabang Gerakan Pramuka Kabupaten Bogor  
> *Klasifikasi: Dokumen Internal Organisasi (Restricted)*

---

## 1. Daftar Dokumen Teknis (Fase 1: Aktif & Terpelihara)

Dokumen teknis ini dikelola menggunakan prinsip **Docs-as-Code** di dalam repositori Git aplikasi untuk memastikan dokumentasi selalu sejalan dengan kode sumber:

* [**01. Skema Database & Alur Autentikasi**](01-arsitektur/skema-database-dan-alur-auth.md)  
  *Kamus data 14 tabel database `saurandb`, relasi penilaian, autentikasi ganda (PIN Kwarran vs Akun Asesor), dan proteksi keamanan IDOR/SQLi.*

* [**02. Setup Lingkungan Kerja & Pengujian Otomatis**](02-operasional/setup-lingkungan-dan-pengujian.md)  
  *Panduan konfigurasi Laragon/Apache Alias, konfigurasi file cache, dan eksekusi 45 pengujian otomatis (unit, feature, dan 16 skenario Acceptance UAT).*

---

## 2. Rencana Dokumen Pengguna (Fase 2: Ditulis Saat *Feature Freeze*)

Berdasarkan rekomendasi tata kelola sistem institusional, dokumen pengguna akhir berikut akan disusun saat pengembangan antarmuka dan proses penilaian telah stabil sepenuhnya:

* `03-manual-pengguna/juknis-pengurus-ranting.md`: Panduan langkah-demi-langkah pengisian evaluasi mandiri dan unggah berkas bukti fisik (eviden).
* `03-manual-pengguna/juknis-tim-penilai.md`: Panduan verifikasi faktual dokumen, penguncian skor akhir, dan pencetakan berita acara.

