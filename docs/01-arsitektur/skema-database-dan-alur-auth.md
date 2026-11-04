# Skema Basis Data & Alur Autentikasi SAURAN

Dokumen ini menjelaskan struktur penyimpanan data pada basis data `saurandb`, hubungan antar-tabel evaluasi, serta alur masuk dan pembatasan hak akses untuk Pengurus Ranting dan Tim Penilai.

---

## 1. Hubungan Antar-Tabel Data

Sistem SAURAN menggunakan basis data relasional MySQL dengan nama `saurandb`. Seluruh proses baca dan tulis data memanfaatkan kueri terparameterisasi (*parameterized query*) untuk mencegah celah injeksi SQL.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        DIAGRAM RELASI DATA INTI                        │
├────────────────────────────────────────────────────────────────────────┤
│                                                                        │
│   [app_md_bidang]                                                      │
│        │ 1                                                             │
│        │ (satu bidang memiliki banyak indikator)                       │
│        ▼ *                                                             │
│   [app_md_indikator] ──┐                                               │
│                        │ *                                             │
│   [app_md_instansi]  ──┼──► [app_md_penilaian] ◄── [app_md_user]       │
│   (40 Kwartir Ranting) │          ▲                                    │
│                        │          │ (Menyimpan nilai mandiri,          │
│                        │          │  nilai verifikasi, & tautan bukti) │
│                        └──────────┘                                    │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Struktur Tabel Utama

### A. Data Kwartir Ranting (`app_md_instansi`)
Menyimpan data identitas 40 Kwartir Ranting di Kabupaten Bogor beserta Kwartir Cabang.

| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_instansi` | `INT (Kunci Utama, Otomatis)` | Nomor pengenal unik instansi. |
| `code_instansi` | `VARCHAR(64)` | Kode instansi (contoh: `kwarran_babakanmadang`). |
| `name_instansi` | `VARCHAR(255)`| Nama resmi kwartir ranting. |
| `district` | `VARCHAR(128)`| Nama kecamatan wilayah ranting. |
| `zone` | `VARCHAR(32)` | Kode pembagian wilayah (`wilayah_1` s.d. `wilayah_4`). |
| `zone_label` | `VARCHAR(128)`| Nama zona wilayah (contoh: *Wilayah IV (Leuwiliang & Barat)*). |
| `address` | `TEXT` | Alamat kantor sekretariat kwartir ranting. |
| `passcode` | `VARCHAR(64)` | Kode sandi atau PIN 6 digit untuk masuk ke sistem. |
| `flag_del` | `TINYINT(1)` | Penanda hapus (`0` = aktif, `1` = terhapus). |

### B. Data Bidang Penilaian (`app_md_bidang`)
Menyimpan 5 bidang penilaian evaluasi Kwartir Tergiat beserta bobot nilainya.

| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_bidang` | `INT (Kunci Utama, Otomatis)` | Nomor urut unik bidang (1 s.d. 5). |
| `code_bidang`| `VARCHAR(32)` | Kode bidang (`ORGANISASI`, `KEU-ADM-SAR`, `HUMAS-ABDIMAS`, `PRAMUKA`, `DIKLAT`). |
| `name_bidang`| `VARCHAR(255)`| Nama lengkap bidang penilaian. |
| `bobot_bidang`| `DECIMAL(5,2)`| Nilai bobot bidang dalam persen (misal: `10.00`, `15.00`). |
| `order_bidang`| `INT` | Urutan tampilan bidang pada sistem. |
| `flag_del` | `TINYINT(1)` | Penanda hapus (`0` = aktif, `1` = terhapus). |

### C. Data Indikator & Syarat Bukti Fisik (`app_md_indikator`)
Menyimpan 116 butir instrumen penilaian dan rincian dokumen bukti fisik (eviden) yang wajib disiapkan.

| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_indikator` | `INT (Kunci Utama, Otomatis)` | Nomor pengenal unik butir instrumen. |
| `id_bidang` | `INT (Kunci Asing)` | Terhubung ke nomor bidang pada `app_md_bidang`. |
| `order_indikator`| `INT` | Urutan penomoran butir di dalam bidang terkait. |
| `name_indikator` | `TEXT` | Uraian butir penilaian kinerja. |
| `bobot_indikator`| `DECIMAL(5,2)` | Nilai persentase bobot butir indikator. |
| `note_indikator` | `TEXT` | Penjelasan berkas dokumen atau bukti fisik yang dibutuhkan. |
| `flag_del` | `TINYINT(1)` | Penanda hapus (`0` = aktif, `1` = terhapus). |

### D. Data Hasil Penilaian & Berkas Bukti (`app_md_penilaian`)
Menyimpan hasil pengisian evaluasi mandiri oleh kwartir ranting dan hasil penilaian verifikasi oleh penilai.

| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_penilaian` | `INT (Kunci Utama, Otomatis)` | Nomor pengenal data penilaian. |
| `id_instansi` | `INT (Kunci Asing)` | Terhubung ke data kwartir ranting pada `app_md_instansi`. |
| `id_indikator` | `INT (Kunci Asing)` | Terhubung ke data butir pada `app_md_indikator`. |
| `id_bidang` | `INT (Kunci Asing)` | Terhubung ke data bidang pada `app_md_bidang`. |
| `id_periode` | `INT` | Nomor periode penilaian yang sedang berjalan. |
| `jum_nilai0` | `INT` | Jumlah volume capaian yang diisi mandiri oleh ranting. |
| `val_nilai0` | `DECIMAL(5,2)` | Nilai skor mandiri = `(bobot * volume mandiri) / 100`. |
| `url_eviden` | `TEXT` | Tautan berkas bukti kegiatan (Google Drive atau dokumen). |
| `note_eviden` | `TEXT` | Catatan penjelasan bukti dari pengurus ranting. |
| `jum_nilai1` | `INT` | Jumlah volume hasil verifikasi oleh tim penilai. |
| `val_nilai1` | `DECIMAL(5,2)` | Nilai skor akhir penilai = `(bobot * volume penilai) / 100`. |
| `note_asesor` | `TEXT` | Catatan masukan atau verifikasi dari tim penilai. |
| `tgl_data` | `DATETIME` | Waktu pencatatan atau perubahan nilai terakhir. |

### E. Data Akun Pengguna & Tim Penilai (`app_md_user` & `app_md_asesor`)
* **`app_md_user`**: Menyimpan data akun penilai dan pengelola (`login_user`, `name_user`, `password_user`, `level_user`).
* **`app_md_asesor`**: Menyimpan profil resmi tim penilai Komisi Evaluasi Tergiat (`name_asesor`, `jab_asesor`, `note_asesor`).

---

## 3. Alur Autentikasi & Pembagian Hak Akses

Sistem SAURAN menerapkan dua jalur masuk dengan hak akses yang terpisah secara tegas:

```
                     ┌──────────────────┐
                     │   Pilihan Peran  │
                     └────────┬─────────┘
                              │
             ┌────────────────┴────────────────┐
             ▼                                 ▼
     [Pengurus Ranting]              [Tim Penilai (Asesor)]
             │                                 │
     Pilih Ranting & PIN              Nama Pengguna & Sandi
             │                                 │
     Pemeriksaan pada                  Pemeriksaan pada
     tabel app_md_instansi             tabel app_md_user
             │                                 │
             ▼                                 ▼
     Sesi Terbuka:                     Sesi Terbuka:
     Akses terkunci hanya pada         Dapat meninjau & menilai
     data ranting bersangkutan         seluruh 40 ranting
```

### Perlindungan Keamanan Data
1. **Pembatasan Akses Antar-Ranting**:
   Pengguna dengan peran Pengurus Ranting dikunci pada nomor instansi asalnya melalui sesi peladen. Upaya pengubahan parameter pada peramban secara otomatis diabaikan oleh sistem.
2. **Pencegahan Tebak Sandi Massal**:
   Jalur masuk dibatasi maksimal 10 kali percobaan dalam kurun 1 menit per alamat IP untuk mencegah upaya pembobolan PIN.
3. **Penyimpanan Nilai Aman**:
   Setiap perubahan nilai dicatat bersama nomor identitas akun pengubah dan waktu penyimpanan pada tabel `app_md_penilaian`.
