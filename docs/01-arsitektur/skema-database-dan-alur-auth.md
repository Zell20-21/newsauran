# Skema Database & Alur Autentikasi Sistem SAURAN
> **Klasifikasi**: Internal Organisasi (Restricted / Private)  
> **Aplikasi**: SAURAN (Sistem Analisis Unggulan Ranting)  
> **Instansi**: Kwartir Cabang Gerakan Pramuka Kabupaten Bogor  

---

## 1. Ikhtisar Arsitektur Data (`saurandb`)

Sistem SAURAN menggunakan database relasional MySQL (`saurandb`). Seluruh manipulasi data menggunakan query terparameterisasi (*parameterized queries*) melalui Laravel Query Builder untuk menjamin kekebalan dari SQL Injection.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        DIAGRAM RELASI DATA INTI                        │
├────────────────────────────────────────────────────────────────────────┤
│                                                                        │
│   [app_md_bidang]                                                      │
│        │ 1                                                             │
│        │                                                               │
│        ▼ *                                                             │
│   [app_md_indikator] ──┐                                               │
│                        │ *                                             │
│   [app_md_instansi]  ──┼──► [app_md_penilaian] ◄── [app_md_user]       │
│        (40 Kwarran)    │          ▲ (Nilai Mandiri,                    │
│                        │          │  Nilai Asesor,                     │
│                        │          │  URL Eviden Drive)                 │
│                        └──────────┘                                    │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Kamus Data Tabel-Tabel Inti

### A. Master Kwartir Ranting (`app_md_instansi`)
Menyimpan identitas 40 Kwartir Ranting se-Kabupaten Bogor dan Kwartir Cabang.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_instansi` | `INT (PK, Auto)` | ID numerik unik instansi / kwarran. |
| `code_instansi` | `VARCHAR(64)` | Kode string unik (contoh: `kwarran_babakanmadang`). |
| `name_instansi` | `VARCHAR(255)`| Nama resmi kwartir ranting. |
| `district` | `VARCHAR(128)`| Nama wilayah kecamatan ranting. |
| `zone` | `VARCHAR(32)` | Kode zona wilayah (`wilayah_1` s.d. `wilayah_4`). |
| `zone_label` | `VARCHAR(128)`| Label zona wilayah (contoh: *Wilayah IV (Leuwiliang & Barat)*). |
| `address` | `TEXT` | Alamat sekretariat Kwartir Ranting. |
| `passcode` | `VARCHAR(64)` | Kode PIN autentikasi 6 digit untuk login mandiri. |
| `flag_del` | `TINYINT(1)` | Soft-delete flag (`0` = aktif, `1` = terhapus). |

### B. Master Bidang Penilaian (`app_md_bidang`)
Menyimpan 5 bidang penilaian utama SAURAN beserta bobot persentasenya.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_bidang` | `INT (PK, Auto)` | ID unik bidang (1 s.d. 5). |
| `code_bidang`| `VARCHAR(32)` | Kode bidang tab (`ORGANISASI`, `KEU-ADM-SAR`, `HUMAS-ABDIMAS`, `PRAMUKA`, `DIKLAT`). |
| `name_bidang`| `VARCHAR(255)`| Nama lengkap bidang penilaian. |
| `bobot_bidang`| `DECIMAL(5,2)`| Bobot nilai bidang (contoh: `10.00`, `15.00`). |
| `order_bidang`| `INT` | Urutan penomoran tab penilaian (1 - 5). |
| `flag_del` | `TINYINT(1)` | Status aktif (`0` = aktif). |

### C. Master Indikator Penilaian (`app_md_indikator`)
Menyimpan 116 butir instrumen penilaian dan rincian dokumen bukti fisik (eviden) yang disyaratkan.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_indikator` | `INT (PK, Auto)` | ID numerik butir indikator. |
| `id_bidang` | `INT (FK)` | Relasi ke `app_md_bidang.id_bidang`. |
| `order_indikator`| `INT` | Nomor urut butir dalam bidang (1 s.d. 25+). |
| `name_indikator` | `TEXT` | Deskripsi instrumen / butir evaluasi. |
| `bobot_indikator`| `DECIMAL(5,2)` | Bobot persentase per butir instrumen. |
| `note_indikator` | `TEXT` | Rincian dokumen fisik/eviden yang wajib diunggah. |
| `flag_del` | `TINYINT(1)` | Status aktif butir instrumen. |

### D. Tabel Penilaian & Eviden (`app_md_penilaian`)
Menampung nilai evaluasi mandiri dari Pengurus Ranting dan nilai verifikasi dari Tim Penilai (Asesor).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_penilaian` | `INT (PK, Auto)` | ID transaksi penilaian. |
| `id_instansi` | `INT (FK)` | Relasi ke `app_md_instansi.id_instansi`. |
| `id_indikator` | `INT (FK)` | Relasi ke `app_md_indikator.id_indikator`. |
| `id_bidang` | `INT (FK)` | Relasi ke `app_md_bidang.id_bidang`. |
| `id_periode` | `INT` | ID periode penilaian SAURAN aktif (default: `1`). |
| `jum_nilai0` | `INT` | Volume capaian mandiri (diisi oleh Kwarran). |
| `val_nilai0` | `DECIMAL(5,2)` | Skor evaluasi mandiri = `(bobot * jum_nilai0) / 100`. |
| `url_eviden` | `TEXT` | Tautan berkas bukti fisik (Google Drive/PDF). |
| `note_eviden` | `TEXT` | Catatan/keterangan dokumen dari Kwarran. |
| `jum_nilai1` | `INT` | Volume verifikasi faktual (diisi oleh Asesor). |
| `val_nilai1` | `DECIMAL(5,2)` | Skor penilaian akhir asesor = `(bobot * jum_nilai1) / 100`. |
| `note_asesor` | `TEXT` | Catatan koreksi/validasi dari Asesor. |
| `tgl_data` | `DATETIME` | Timestamp pembaruan data terakhir. |

### E. Akun Pengguna & Asesor (`app_md_user` & `app_md_asesor`)
* **`app_md_user`**: Menyimpan kredensial login Asesor/Admin (`login_user`, `name_user`, `password_user`, `level_user`).
* **`app_md_asesor`**: Menyimpan profil publik Tim Penilai Komisi Evaluasi Tergiat (`name_asesor`, `jab_asesor`, `note_asesor`).

---

## 3. Alur Autentikasi Ganda (*Dual Role Architecture*)

Sistem SAURAN memisahkan secara ketat dua mekanisme masuk untuk mencegah pencampuran otoritas (*Separation of Concerns*):

```
                     ┌──────────────────┐
                     │   Form Login     │
                     └────────┬─────────┘
                              │
               Pilih Peran?   ▼
             ┌────────────────────────────────┐
             │                                │
    [Role: Kwarran]                  [Role: Asesor]
             │                                │
  Input: Kwarran ID + PIN           Input: Username + Password
             │                                │
    Cek app_md_instansi              Cek app_md_user
  (passcode = PIN 6 digit)         (password verify bcrypt/MD5)
             │                                │
             ▼                                ▼
  Session: role = kwarran          Session: role = asesor
  Binding: kwarran_id terkunci     Binding: asesor_id, unrestricted
             │                                │
             └────────────────┬───────────────┘
                              │
                              ▼
                   Akses Route /desk & API
                (Dilindungi sauran.auth)
```

### Mitigasi Keamanan & IDOR (*Insecure Direct Object References*)
1. **Otorisasi Resource Level**:
   - Pengguna dengan peran `kwarran` dikunci mutlak ke ID instansi asalnya melalui sesi server (`session('kwarran.id')`).
   - Jika pengguna memanipulasi parameter query `?kwarran=kwarran.ciampea`, sistem secara otomatis mengabaikan parameter tersebut dan memaksa penggunaan ID kwarran dari sesi login.
2. **Rate Limiting**:
   - Endpoint login (`POST /login`) dibatasi oleh middleware `throttle:10,1` (maksimal 10 percobaan per menit per alamat IP) untuk mencegah *brute-force* tebak PIN.
3. **Audit Trail**:
   - Setiap mutasi data di `app_md_penilaian` mencatat `id_user` operator dan timestamp pembaruan `tgl_data`.

