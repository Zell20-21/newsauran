# Arsitektur, Skema Data, dan Autentikasi SAURAN

## Batas Aplikasi

Permintaan HTTP diterjemahkan oleh controller, sedangkan operasi aplikasi berada dalam kelas `Actions`:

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
│   │   ├── AuthSessionController.php
│   │   ├── DashboardController.php
│   │   ├── EvidenceController.php
│   │   └── LandingPageController.php
│   └── Requests/
└── Models/
```

- `LandingPageController` membaca konten publik melalui `SauranData`.
- `AuthSessionController` membuat dan menghapus sesi.
- `DashboardController` meminta satu model tampilan dari `BuildDashboardData`.
- `EvidenceController` mengembalikan JSON dan Problem Details untuk galat.
- `SaveEvidence` memvalidasi target, bidang, indikator, dan periode sebelum menulis secara atomik.

Basis data merupakan dependensi wajib untuk autentikasi dan dasbor privat. Gangguan basis data menghasilkan status `503`; nilai atau eviden contoh tidak ditampilkan.

## Relasi Data

```text
app_md_instansi ─┐
app_md_periode ──┼── app_md_penilaian
app_md_bidang ───┤          │
app_md_indikator ┘          └── app_md_user
```

Tabel utama:

| Tabel | Fungsi |
|---|---|
| `app_md_instansi` | Identitas Kwarcab dan Kwartir Ranting, status aktif, kode, serta hash PIN. |
| `app_md_bidang` | Lima bidang penilaian dan bobotnya. |
| `app_md_indikator` | Indikator, urutan, bobot, dan syarat eviden. |
| `app_md_periode` | Periode penilaian aktif. |
| `app_md_penilaian` | Nilai mandiri, nilai asesor, tautan eviden, dan catatan. |
| `app_md_user` | Akun asesor dan pengelola. |
| `app_md_asesor` | Profil anggota tim penilai. |

Kombinasi berikut unik pada `app_md_penilaian`:

```text
(id_instansi, id_indikator, id_periode)
```

Batasan tersebut mendukung operasi pembaruan idempoten dan mencegah dua baris untuk satu penilaian.

## Alur Autentikasi

### Pengurus Ranting

1. Pengguna memilih ranting dan memasukkan PIN.
2. `LoginRequest` memvalidasi bentuk masukan.
3. `AuthenticateSauranAccount` mencari instansi `KWARRAN` yang aktif.
4. Hash diverifikasi melalui hasher Laravel.
5. Sesi menyimpan `id_instansi`; parameter ranting dari URL tidak dapat mengganti batas sesi tersebut.

### Asesor

1. Pengguna memasukkan nama pengguna dan kata sandi.
2. Akun harus aktif dan memiliki tingkat pengguna yang diizinkan.
3. Sesi menyimpan identitas asesor.
4. Setiap penyimpanan wajib mengirim `kwarran_id` aktif; tidak ada target bawaan.

Hash MD5 lama hanya diterima sebagai jalur migrasi satu kali. Setelah login berhasil, nilai langsung diganti dengan bcrypt. Kata sandi teks polos ditolak.

## Penulisan Eviden

`SaveEvidence` menjalankan urutan berikut dalam transaksi:

1. Menentukan instansi dari sesi ranting atau target asesor.
2. Memastikan instansi merupakan `KWARRAN` aktif.
3. Mengambil periode terbaru yang aktif.
4. Memastikan indikator termasuk dalam bidang yang dikirim.
5. Menghitung nilai dari bobot dan volume.
6. Menjalankan `upsert` berdasarkan kunci unik penilaian.

Permintaan ranting hanya memperbarui kolom mandiri. Permintaan asesor hanya memperbarui kolom verifikasi.
