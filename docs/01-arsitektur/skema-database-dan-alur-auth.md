# Arsitektur, Skema Data, dan Autentikasi SAURAN

Dokumen ini memuat spesifikasi teknis arsitektur perangkat lunak, struktur data relasional, mekanisme keamanan kredensial, serta alur autentikasi dan otorisasi pengguna pada platform Sistem Analisis Unggulan Ranting (SAURAN).

---

## 1. Batasan dan Struktur Lapisan Aplikasi

Aplikasi mengadopsi pola arsitektur tindakan tunggal (*single-action pattern*). Permintaan HTTP diterima oleh pengendali (*controller*) untuk translasi protokol, sedangkan logika bisnis, validasi integritas data, dan mutasi atomik didelegasikan ke kelas aksi (*action classes*):

```text
app/
├── Actions/
│   ├── Assessment/
│   │   ├── BuildDashboardData.php
│   │   └── SaveEvidence.php
│   └── Authentication/
│       └── AuthenticateSauranAccount.php
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AuthSessionController.php
│   │   ├── CaptchaController.php
│   │   ├── DashboardController.php
│   │   ├── EvidenceController.php
│   │   └── LandingPageController.php
│   └── Requests/
│       ├── LoginRequest.php
│       └── SaveEvidenceRequest.php
├── Models/
│   ├── Asesor.php
│   ├── Bidang.php
│   ├── Indikator.php
│   ├── Instansi.php
│   ├── Penilaian.php
│   ├── Periode.php
│   └── User.php
└── Services/
    └── CaptchaService.php
```

Tanggung jawab komponen:
- `LandingPageController`: Menyajikan informasi publik dan ringkasan capaian ranting melalui lapisan tembolok `SauranData`.
- `CaptchaController`: Menghasilkan token tantangan Captcha berbasis grafis vektor (SVG) sekali pakai untuk memvalidasi interaksi manusia.
- `AuthSessionController`: Mengelola siklus hidup sesi pengguna (autentikasi dan pembersihan sesi).
- `DashboardController`: Meminta model tampilan tunggal dari `BuildDashboardData` untuk dasbor evaluasi.
- `AdminController`: Menyediakan dasbor pengelola untuk pemantauan instrumen, periode, dan rekapitulasi penilaian.
- `EvidenceController`: Menangani mutasi data penilaian dan berkas bukti secara asinkron dengan keluaran JSON berstandar RFC 9457 (*Problem Details*).
- `SaveEvidence`: Memvalidasi batas ranting, kesesuaian bidang indikator, serta periode aktif dalam satu transaksi atomik.

Ketersediaan basis data merupakan dependensi mutlak bagi area privat dan proses autentikasi. Apabila koneksi basis data terputus, sistem merespons dengan kode status HTTP 503 tanpa menampilkan data tiruan atau nilai semu.

---

## 2. Model Peran dan Pembatasan Hak Akses

Sistem membedakan tiga peran operasional dengan hak akses terisolasi:

| Peran | Tingkat Pengguna | Batas Akses | Tanggung Jawab Operasional |
|---|---|---|---|
| **Kwartir Ranting** | Instansi (Tingkat 3) | Dasbor Mandiri (`/desk?cmode=2026_self`) | Mengisi formulir evaluasi mandiri, menginput tautan berkas bukti kegiatan, dan meninjau capaian mandiri rantingnya sendiri. Terkunci secara mutlak pada `id_instansi` yang tercatat dalam sesi. |
| **Tim Penilai (Asesor)** | Tingkat 2 | Dasbor Verifikasi (`/desk?cmode=2026_final`) | Memeriksa berkas fisik/digital dari seluruh kwartir ranting, memvalidasi nilai mandiri, menetapkan nilai faktual terverifikasi, dan menyematkan catatan verifikasi. |
| **Administrator** | Tingkat 1 | Panel Pengelola (`/admin`) | Mengelola periode aktif evaluasi, memperbarui instrumen indikator dan bobot persentase bidang, memantau sinkronisasi berkas ranting, serta mengunduh rekapitulasi nilai akhir. |

---

## 3. Relasi dan Skema Basis Data

Hubungan antar-entitas inti dalam basis data relasional:

```text
app_md_instansi ──────┐
app_md_periode  ──────┼─── app_md_penilaian
app_md_bidang   ──────┤           │
app_md_indikator ─────┘           └── app_md_user
```

Rincian tabel utama:

| Nama Tabel | Fungsi Penyimpanan | Kolom Kunci Utama & Kunci Asing |
|---|---|---|
| `app_md_instansi` | Data induk Kwartir Cabang dan 40 Kwartir Ranting, zona wilayah (*panduwil*), status aktif, serta hash kata sandi ranting (`st_pswd`). | Kunci Utama: `id_instansi` |
| `app_md_bidang` | Definisi bidang penilaian PETIKK beserta bobot persentasenya. | Kunci Utama: `id_bidang` |
| `app_md_indikator` | Butir instrumen evaluasi, nomor urut, bobot butir, dan pedoman bukti fisik. | Kunci Utama: `id_indikator`<br>Kunci Asing: `id_bidang` |
| `app_md_periode` | Data periode tahun penilaian aktif. | Kunci Utama: `id_periode` |
| `app_md_penilaian` | Lembar kerja penilaian, mencakup skor mandiri ranting, skor verifikasi asesor, tautan berkas bukti, dan catatan penilai. | Kunci Utama: `id_penilaian`<br>Kunci Unik Komposit: `(id_instansi, id_indikator, id_periode)` |
| `app_md_user` | Akun pengguna untuk Administrator, Asesor, dan akun pendukung ranting. | Kunci Utama: `id_user`<br>Kunci Asing: `id_instansi`, `id_bidang` |
| `app_md_asesor` | Profil biodata tim penilai dan penugasan bidang verifikasi. | Kunci Utama: `id_asesor` |

### Integritas Data Penilaian

Kombinasi komposit berikut bersifat unik pada tabel `app_md_penilaian`:

```sql
UNIQUE KEY `uniq_assessment_target` (`id_instansi`, `id_indikator`, `id_periode`)
```

Batasan ini menjamin operasi penulisan bersifat idempoten (*upsert*), mencegah duplikasi data akibat klik ganda atau pengiriman formulir simultan.

---

## 4. Mekanisme Keamanan dan Hashing Kata Sandi

Sistem menerapkan prinsip keamanan ketat pada seluruh pengelolaan kata sandi:

### Standar Enkripsi Modern (Bcrypt)
- Kata sandi tidak pernah disimpan dalam format teks polos (*plaintext*).
- Seluruh kata sandi baru diproses menggunakan algoritma Bcrypt dengan faktor beban kerja (*cost factor*) 12 melalui fungsi `Hash::make()`.
- Verifikasi kata sandi dijalankan secara aman melalui `Hash::check()`.

### Pembaruan Otomatis Hash Warisan (*Transparent Rehash*)
- Basis data historis Kwartir Cabang memuat hash kata sandi lama dalam format MD5 heksadesimal 32 karakter (misalnya pada tabel `app_md_instansi.st_pswd` dan `app_md_user.pswd`).
- Kelas `AuthenticateSauranAccount` mendeteksi hash warisan tersebut melalui pencocokan konstan waktu `hash_equals($stored, md5($plain))`.
- Saat pengguna berhasil masuk untuk pertama kali menggunakan kata sandi yang valid, sistem secara otomatis mengonversi dan memperbarui hash lama tersebut menjadi Bcrypt modern pada tabel `app_md_instansi` dan `app_md_user`.
- Kata sandi teks polos yang tidak cocok dengan hash Bcrypt maupun MD5 akan ditolak secara mutlak.

---

## 5. Pertahanan Sesi dan Pencegahan Serangan Web

1. **Proteksi Fiksasi Sesi (*Session Fixation*)**:
   Setelah kredensial dan Captcha dinyatakan valid, pengendali autentikasi memanggil `request()->session()->regenerate()` untuk menerbitkan pengenal sesi baru dan menggugurkan pengenal lama.

2. **Validasi Captcha Sekali Pakai**:
   Setiap upaya login wajib menyertakan kode Captcha yang dihasilkan oleh `CaptchaService`. Token Captcha disimpan dalam sesi terenkripsi dengan masa kedaluwarsa 5 menit. Segera setelah diverifikasi (baik berhasil maupun gagal), token lama langsung dimusnahkan untuk mencegah serangan pengulangan (*replay attack*).

3. **Pembatasan Laju Permintaan (*Rate Limiting*)**:
   Rute login publik dilindungi pembatas laju 10 permintaan per menit per alamat IP guna menahan serangan pencarian acak kata sandi (*brute-force*).

4. **Pencegahan Akses Objek Langsung (*Anti-IDOR*)**:
   Permintaan pengisian evaluasi oleh Kwartir Ranting secara mutlak mengambil identitas instansi dari sesi terautentikasi (`session('kwarran.id_instansi')`), bukan dari parameter URL atau muatan permintaan (*request body*). Upaya mengubah parameter ranting lain pada peramban akan diabaikan oleh sistem.

---

## 6. Prosedur Penulisan Eviden (`SaveEvidence`)

Proses penyimpanan evaluasi dijalankan di dalam transaksi basis data terisolasi:

1. Sistem menentukan `id_instansi` target:
   - Untuk Kwartir Ranting: Diambil langsung dari sesi terverifikasi.
   - Untuk Tim Penilai: Diambil dari parameter terotorisasi yang dikirimkan bersama identitas penilai.
2. Memverifikasi bahwa instansi berstatus `AKTIF` dan berkategori `KWARRAN`.
3. Mengambil `id_periode` berjalan yang aktif.
4. Memvalidasi bahwa indikator yang dinilai terdaftar sah di bawah bidang yang bersangkutan.
5. Menghitung capaian skor berdasarkan rumus bobot indikator dan volume kegiatan.
6. Menjalankan penyimpanan idempoten (*upsert*) pada tabel `app_md_penilaian`.
   - Permintaan peran Kwartir Ranting hanya diizinkan memperbarui kolom mandiri (`persen_mandiri`, `skor_mandiri`, `link_eviden`, `catatan_mandiri`).
   - Permintaan peran Tim Penilai hanya diizinkan memperbarui kolom verifikasi (`persen_verifikasi`, `skor_verifikasi`, `catatan_asesor`, `id_asesor`).
