# Rencana Audit Struktur dan Kualitas SAURAN

**Status:** Rencana saja; belum ada persetujuan untuk penataan ulang kode  
**Tanggal audit:** 5 November 2026  
**Lingkup:** struktur folder, batas tanggung jawab, keterbacaan, keamanan, integritas data, pengujian, dan dependensi

## Kesimpulan

Struktur tingkat atas mengikuti susunan Laravel dan tidak memerlukan pemindahan folder secara besar-besaran. Pemecahan halaman ke partial juga sudah memperbaiki keterbacaan `welcome.blade.php` dan `desk.blade.php`.

Kode belum cukup bersih atau aman untuk dianggap siap produksi. Masalah utama bukan nama folder, melainkan batas tanggung jawab dan integritas data:

- `DeskController` menangani pemilihan pengguna, kueri, pemetaan data, perhitungan nilai, otorisasi target, dan penyimpanan dalam 389 baris.
- `SauranData` menangani konfigurasi, tembolok, kueri, pemetaan, serta pemulihan kegagalan dalam 436 baris.
- `SauranFallbackData` berisi 2.180 baris data statis dan dapat menampilkan nilai contoh ketika basis data gagal.
- Logika dasbor sisi klien berada dalam partial Blade sepanjang 608 baris.
- Tata letak publik sepanjang 507 baris mencampur kerangka halaman, navigasi, autentikasi, notifikasi, dan dialog masuk.
- Lingkungan tes tidak terisolasi dari MySQL lokal dan hasil suite bergantung pada urutan tes.

Penilaian per area:

| Area | Status | Ringkasan |
|---|---|---|
| Struktur Laravel tingkat atas | Baik | `app`, `database`, `resources`, `routes`, dan `tests` berada di tempat yang lazim. |
| Pemisahan tampilan | Campuran | Halaman sudah memakai partial, tetapi beberapa partial masih berukuran 345–608 baris. |
| Batas backend | Perlu perbaikan | Controller dan kelas `Support` memuat terlalu banyak tanggung jawab. |
| Keterbacaan | Campuran | Penamaan domain cukup jelas, tetapi duplikasi pemetaan dan komentar naratif menambah beban baca. |
| Integritas data | Tidak layak produksi | Ada target instansi bawaan, data contoh saat kegagalan, dan penulisan tanpa transaksi. |
| Keamanan | Tidak layak produksi | MD5/plaintext masih diterima dan dependensi PHP memiliki advisori aktif. |
| Pengujian | Tidak dapat dijadikan gerbang | Suite terisolasi gagal dan konfigurasi baku dapat memakai MySQL Laragon. |

## Temuan

### 1. Target penilaian asesor dapat jatuh ke instansi yang salah

**Keparahan:** Kritis  
**Kategori:** Kebenaran / Integritas data  
**Lokasi:** `app/Http/Controllers/DeskController.php:238-249`, `resources/views/desk/partials/scripts.blade.php:323-339`  
**Dampak:** Penilaian asesor untuk ranting terpilih dapat tersimpan ke `id_instansi = 4`, sehingga nilai satu ranting menimpa data ranting lain.  
**Bukti:** Permintaan JavaScript tidak mengirim `kwarran_id`. Ketika sesi asesor tidak memiliki `kwarran`, controller memakai nilai bawaan `4`.  
**Perbaikan:** Kirim identitas target terpilih, validasi target sebagai instansi `KWARRAN` aktif, tolak permintaan tanpa target, dan hapus nilai bawaan.

### 2. Kegagalan basis data dapat ditampilkan sebagai nilai penilaian nyata

**Keparahan:** Kritis  
**Kategori:** Kebenaran / Ketahanan  
**Lokasi:** `app/Support/SauranData.php:339-343`, `app/Support/SauranData.php:430-434`, `app/Support/SauranFallbackData.php:471-654`, `app/Support/SauranFallbackData.php:657-2180`  
**Dampak:** Saat kueri gagal, dasbor dapat menampilkan skor contoh `5.00`, tautan contoh, dan catatan contoh seolah-olah berasal dari basis data. Keputusan penilaian dapat dibuat berdasarkan data palsu.  
**Bukti:** Semua `Throwable` ditelan lalu metode mengembalikan data contoh penilaian dan eviden.  
**Perbaikan:** Perlakukan basis data sebagai dependensi wajib untuk dasbor privat. Tampilkan status galat yang jelas dan catat exception. Fallback hanya boleh dipakai untuk konten publik nontransaksional yang diberi label dan tidak menyerupai data pengguna.

### 3. Kata sandi memakai MD5 dan menerima nilai plaintext

**Keparahan:** Tinggi  
**Kategori:** Keamanan / Autentikasi  
**Lokasi:** `app/Http/Controllers/HomeController.php:47-50`, `app/Http/Controllers/HomeController.php:116-119`, `database/seeders/SauranDatabaseSeeder.php:126`, `database/seeders/SauranDatabaseSeeder.php:169`, `database/seeders/SauranDatabaseSeeder.php:212`  
**Dampak:** Kebocoran basis data memudahkan pemulihan kata sandi. Penerimaan plaintext memperluas dampak data lama yang tersimpan tanpa hash.  
**Bukti:** Login membandingkan `md5()` dan nilai masukan langsung terhadap kolom kata sandi. Seeder juga menulis MD5.  
**Perbaikan:** Pakai `Hash::check()` dan Argon2id atau bcrypt. Buat migrasi kredensial lama: verifikasi MD5 hanya selama masa transisi, segera hash ulang setelah login berhasil, paksa penggantian untuk nilai plaintext, lalu hapus jalur lama.

### 4. Validasi volume dapat dilewati melalui nama bidang masukan lain

**Keparahan:** Tinggi  
**Kategori:** Keamanan / Validasi  
**Lokasi:** `app/Http/Requests/StoreEvidenRequest.php:32-48`, `app/Http/Controllers/DeskController.php:308-325`  
**Dampak:** `val_jum` dan `val_jum1` dapat berisi angka negatif, nilai sangat besar, atau tipe yang tidak sesuai walaupun `volume` memiliki aturan `numeric|min:0`. Data volume negatif dapat tersimpan.  
**Bukti:** Controller mengutamakan `val_jum` dan `val_jum1`, sedangkan kedua bidang tersebut hanya memiliki aturan `nullable`.  
**Perbaikan:** Tetapkan satu kontrak permintaan. Gunakan aturan numerik, batas minimum/maksimum, aturan `mode`, aturan URL, serta larangan bidang asesor untuk akun ranting.

### 5. Penulisan penilaian tidak atomik dan pembentukan ID rawan benturan

**Keparahan:** Tinggi  
**Kategori:** Kebenaran / Konkruensi  
**Lokasi:** `app/Http/Controllers/DeskController.php:329-360`, `database/migrations/2026_01_01_000007_create_app_md_penilaian_table.php:29-30`  
**Dampak:** Dua permintaan serentak dapat membuat ID yang sama atau dua baris untuk kombinasi penilaian yang sama. Pembacaan lalu pembaruan juga dapat kehilangan perubahan.  
**Bukti:** Kode memakai `max(id_penilaian) + 1`, memeriksa baris, lalu menulis tanpa transaksi. Indeks gabungan yang ada bukan indeks unik.  
**Perbaikan:** Serahkan ID kepada `AUTO_INCREMENT`, tambahkan batasan unik `(id_instansi, id_indikator, id_periode)`, lalu gunakan transaksi dan operasi pembaruan-atau-pembuatan yang didukung batasan basis data.

### 6. Dependensi PHP memiliki enam advisori keamanan aktif

**Keparahan:** Tinggi  
**Kategori:** Keamanan / Rantai pasok  
**Lokasi:** `composer.lock`  
**Dampak:** Jalur HTTP, pencocokan rute, host, dan header terusan dapat terkena kelemahan yang sudah dipublikasikan. Keterpakaian setiap advisori bergantung pada konfigurasi peladen, tetapi versi rentan tetap harus diperbarui.  
**Bukti:** `composer audit` keluar dengan kode `1` dan melaporkan enam advisori pada `symfony/http-foundation`, `symfony/http-kernel`, dan `symfony/routing`. Versi terpasang adalah `7.4.22`; advisori menyatakan perbaikan tersedia mulai `7.4.23`.  
**Perbaikan:** Perbarui paket Symfony melalui batas dependensi Laravel, jalankan kembali audit, suite tes, dan pemeriksaan rute sebelum rilis.

### 7. Suite tes dapat memakai MySQL lokal dan tidak terisolasi antar-tes

**Keparahan:** Tinggi  
**Kategori:** Kebenaran / Pengujian  
**Lokasi:** `phpunit.xml:27-29`, `tests/Feature/DeskTest.php:9-138`, `tests/Feature/DeskSecurityBoundaryTest.php:18-154`, `tests/Feature/SauranUatTest.php:19-201`  
**Dampak:** Menjalankan tes biasa dapat menulis ke basis data Laragon. Data dari satu tes juga memengaruhi tes berikutnya, sehingga hasil bergantung pada urutan dan keadaan awal.  
**Bukti:** Pengaturan SQLite di `phpunit.xml` dikomentari. Koneksi baku aplikasi adalah MySQL. Pada SQLite sementara, 60 tes menghasilkan 39 lulus, 5 gagal, dan 16 galat; galat dominan berupa benturan kunci serta data uji yang tidak lengkap.  
**Perbaikan:** Tetapkan basis data tes khusus melalui `.env.testing` atau `phpunit.xml`, gunakan `RefreshDatabase`, migrasi yang sama dengan aplikasi, serta factory/seeder uji yang dimiliki setiap tes.

### 8. Exception ditelan atau dikirim mentah ke klien

**Keparahan:** Sedang  
**Kategori:** Keamanan / Observabilitas  
**Lokasi:** `app/Http/Controllers/HomeController.php:33-45`, `app/Http/Controllers/HomeController.php:84-106`, `app/Http/Controllers/DeskController.php:371-375`, `app/Support/SauranData.php:57-434`  
**Dampak:** Operator tidak dapat membedakan kredensial salah dari gangguan basis data, sedangkan klien dapat menerima pesan driver, nama tabel, atau rincian internal.  
**Bukti:** Beberapa blok `catch` kosong. Jalur penyimpanan menambahkan `$e->getMessage()` ke respons JSON.  
**Perbaikan:** Catat exception dengan konteks aman, kembalikan pesan generik kepada pengguna, dan bedakan kegagalan dependensi dari kesalahan masukan.

### 9. Controller dan kelas data mencampur terlalu banyak tanggung jawab

**Keparahan:** Sedang  
**Kategori:** Arsitektur / Keterbacaan  
**Lokasi:** `app/Http/Controllers/DeskController.php:17-377`, `app/Http/Controllers/HomeController.php:12-151`, `app/Support/SauranData.php:10-435`  
**Dampak:** Perubahan kecil pada autentikasi, pemetaan, atau penilaian memiliki area dampak luas dan sulit diuji terpisah.  
**Bukti:** Satu metode controller membangun seluruh model tampilan; metode penyimpanan juga menyelesaikan target, periode, indikator, kalkulasi, dan persistensi.  
**Perbaikan:** Pertahankan controller sebagai penerjemah HTTP. Ekstrak operasi autentikasi, penyusunan data dasbor, dan penyimpanan eviden menjadi kelas operasi yang terfokus. Jangan menambah lapisan repositori tanpa kebutuhan nyata.

### 10. Aturan domain lima bidang tersebar di beberapa tempat

**Keparahan:** Sedang  
**Kategori:** Duplikasi / Kebenaran  
**Lokasi:** `app/Http/Controllers/DeskController.php:43-85`, `app/Http/Controllers/DeskController.php:129-205`, `app/Http/Controllers/DeskController.php:268-275`, `database/seeders/SauranDatabaseSeeder.php:38-44`, `app/Support/SauranFallbackData.php:7-2180`, `resources/views/desk/partials/scripts.blade.php:521-534`  
**Dampak:** Perubahan kode, nama, atau bobot bidang harus diselaraskan manual dan mudah menghasilkan data yang berbeda antara backend, tampilan, seeder, serta fallback.  
**Bukti:** Pemetaan yang sama muncul lebih dari tiga kali. Audit token khusus tidak tersedia karena `jscpd` dan perintah `asc dedup` tidak terpasang; temuan ini berasal dari pencarian leksikal.  
**Perbaikan:** Tetapkan satu sumber domain dari basis data atau konfigurasi terversi. Turunkan alias tampilan, label radar, dan seeder dari sumber tersebut.

### 11. Model membuka semua atribut untuk pengisian massal

**Keparahan:** Sedang  
**Kategori:** Keamanan / Pemeliharaan  
**Lokasi:** `app/Models/Asesor.php:13`, `app/Models/Bidang.php:14`, `app/Models/Indikator.php:15`, `app/Models/Instansi.php:14`, `app/Models/Penilaian.php:14`, `app/Models/Periode.php:14`  
**Dampak:** Pemakaian `create()` atau `update()` dengan data permintaan pada masa depan dapat mengubah `id_user`, `flag_del`, identitas induk, atau atribut sensitif lain.  
**Bukti:** Semua model domain memakai `protected $guarded = [];`.  
**Perbaikan:** Gunakan daftar `$fillable` yang sesuai dengan operasi atau pemetaan atribut eksplisit. Pertahankan otorisasi dan validasi sebagai batas terpisah.

### 12. Aksi keluar memakai permintaan GET

**Keparahan:** Sedang  
**Kategori:** Keamanan / Kontrak HTTP  
**Lokasi:** `routes/web.php:18-19`, `resources/views/components/layouts/app.blade.php:93-97`, `resources/views/components/layouts/app.blade.php:153-156`  
**Dampak:** Tautan lintas situs, pramuat peramban, atau perayap dapat mengakhiri sesi tanpa niat pengguna.  
**Bukti:** `/logout` dan `/out.php` menerima GET.  
**Perbaikan:** Gunakan POST dengan CSRF. Pertahankan alias lama hanya sebagai pengalihan aman selama masa transisi bila masih dibutuhkan.

### 13. Tampilan sudah dipecah, tetapi perilaku dan tata letak masih terlalu besar

**Keparahan:** Rendah  
**Kategori:** Keterbacaan / Pemeliharaan  
**Lokasi:** `resources/views/desk/partials/scripts.blade.php:1-608`, `resources/views/components/layouts/app.blade.php:1-507`, `resources/views/desk/partials/dashboard-view.blade.php:1-380`, `resources/views/desk/partials/entry-eviden.blade.php:1-345`  
**Dampak:** Perubahan interaksi atau dialog memerlukan pembacaan file panjang dan sulit diuji tanpa merender seluruh halaman.  
**Bukti:** JavaScript, data Blade, Chart.js, navigasi, footer, formulir masuk, dan notifikasi masih bercampur dalam beberapa file besar.  
**Perbaikan:** Pindahkan perilaku dasbor ke modul `resources/js`, pertahankan data awal melalui `@js`, dan pecah tata letak berdasarkan antarmuka yang memiliki masukan jelas.

### 14. Gaya PHP belum konsisten dengan Laravel Pint

**Keparahan:** Rendah  
**Kategori:** Keterbacaan  
**Lokasi:** 28 berkas PHP yang dilaporkan Laravel Pint  
**Dampak:** Perbedaan spasi, impor tidak terpakai, dan susunan atribut menambah derau saat tinjauan kode.  
**Bukti:** `php vendor/bin/pint --test` keluar dengan kode `1`.  
**Perbaikan:** Jalankan Pint setelah perubahan perilaku dipisahkan dan tes aman. Hindari mencampur pemformatan massal dengan perbaikan logika dalam satu perubahan.

## Rencana Pelaksanaan

Urutan berikut sengaja mendahulukan bukti pengujian dan integritas data sebelum pemindahan kode.

### Tahap 0 — Amankan dasar kerja

1. Simpan atau pisahkan perubahan kerja yang sekarang belum dikomit; jangan melakukan reset terhadap pekerjaan tersebut.
2. Tetapkan SQLite sementara atau basis data MySQL khusus tes yang tidak berbagi data dengan Laragon pengembangan.
3. Gunakan `RefreshDatabase` dan satu seeder/factory uji; hapus pembuatan skema berulang dari `setUp()` setelah cakupan setara tersedia.
4. Tambahkan tes regresi yang gagal untuk:
   - asesor memilih ranting selain ID 4 lalu nilai tersimpan ke ranting itu;
   - permintaan tanpa target asesor ditolak;
   - `val_jum` dan `val_jum1` negatif ditolak;
   - gangguan basis data tidak menghasilkan nilai contoh;
   - exception internal tidak muncul pada respons.

**Gerbang selesai:** tes tidak menyentuh basis data pengembangan, dapat berjalan sendiri maupun bersama, dan hasilnya tidak bergantung urutan.

### Tahap 1 — Tutup risiko keamanan dan korupsi data

1. Perbarui paket Symfony yang terkena advisori dan ulangi `composer audit`.
2. Hapus target instansi bawaan serta validasi target berdasarkan peran dan status aktif.
3. Perketat `StoreEvidenRequest` dan `LoginRequest` dengan aturan nilai yang diizinkan, tipe, batas angka, serta URL HTTP/HTTPS.
4. Tambahkan batasan unik penilaian dan ubah penyimpanan menjadi transaksi atomik.
5. Hentikan pengiriman pesan exception ke klien; tambahkan pencatatan terstruktur.
6. Migrasikan MD5/plaintext ke hasher Laravel dengan masa transisi terukur.
7. Ubah keluar menjadi POST ber-CSRF.

**Gerbang selesai:** seluruh tes keamanan dan integritas lulus, `composer audit` tidak melaporkan advisori yang belum dimitigasi, dan tidak ada nilai contoh pada jalur privat.

### Tahap 2 — Pisahkan batas HTTP dari operasi aplikasi

Target struktur minimal, bukan arsitektur berlapis berlebihan:

```text
app/
├── Actions/
│   ├── Authentication/
│   │   └── AuthenticateSauranAccount.php
│   └── Assessment/
│       ├── BuildDashboardData.php
│       └── SaveEvidence.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthSessionController.php
│   │   ├── DashboardController.php
│   │   ├── EvidenceController.php
│   │   └── LandingPageController.php
│   └── Requests/
├── Models/
└── Support/
```

1. Pertahankan nama rute publik agar antarmuka tidak berubah.
2. Pindahkan autentikasi dari `HomeController` ke satu operasi teruji.
3. Pindahkan pembangunan model tampilan dari `DeskController@index`.
4. Pindahkan transaksi penilaian dari `DeskController@storeEviden`.
5. Gunakan penyuntikan dependensi; jangan memakai `app()` atau penentu layanan tersembunyi.

**Gerbang selesai:** controller hanya menangani permintaan, otorisasi, pemanggilan operasi, dan respons; setiap operasi memiliki tes jalur berhasil serta gagal.

### Tahap 3 — Tetapkan satu sumber aturan domain

1. Jadikan tabel bidang dan indikator sebagai sumber utama.
2. Simpan alias antarmuka dalam satu konfigurasi kecil bila skema lama masih memerlukannya.
3. Hapus data skor/eviden contoh dari fallback privat.
4. Batasi fallback publik pada konten yang tidak berubah atau gunakan salinan tembolok terakhir yang diberi status kedaluwarsa.
5. Tambahkan mekanisme invalidasi tembolok saat data master berubah; hindari `rememberForever` tanpa jalur invalidasi operasional.

**Gerbang selesai:** perubahan satu bidang tidak memerlukan penyuntingan controller, JavaScript, seeder, dan fallback secara terpisah.

### Tahap 4 — Rapikan antarmuka tanpa mengubah perilaku

1. Pindahkan `sauranDashboard()` ke `resources/js/sauran-dashboard.js`.
2. Pindahkan CSS khusus halaman dari `desk.blade.php` ke aset sumber yang sesuai.
3. Pecah tata letak publik menjadi komponen navigasi, footer, dialog masuk, dan notifikasi bila masing-masing memiliki masukan yang jelas.
4. Pertahankan partial `welcome` dan `desk` yang sudah memiliki batas visual yang baik.
5. Muat Chart.js melalui dependensi terkelola Vite atau kunci versi CDN beserta integritas sumber.

**Gerbang selesai:** Blade berfokus pada markup dan pengikatan data, sedangkan perilaku dapat diuji sebagai modul JavaScript.

### Tahap 5 — Pemformatan dan pengurangan derau

1. Jalankan Pint pada perubahan yang sudah memiliki tes.
2. Hapus komentar yang hanya menceritakan ulang kode, penanda bagian dekoratif, dan klaim keamanan seperti “zero SQL injection risk”.
3. Tambahkan tipe kembalian controller dan bentuk array PHPDoc pada batas data yang belum dapat memakai objek bernilai.
4. Lakukan audit duplikasi token setelah alat dipasang; terapkan aturan tiga kemunculan dan jangan mengekstrak dua kemunculan yang belum stabil.

**Gerbang selesai:** Pint lulus, build Vite lulus, suite penuh lulus, dan diff pemformatan terpisah dari perubahan perilaku.

## Verifikasi Audit

| Pemeriksaan | Hasil |
|---|---|
| `php -v` | Lulus, PHP 8.3.36 |
| Dependensi langsung Composer | Laravel 13.39.0, PHPUnit 12.5.42, Pint 1.32.1 |
| `composer audit` | Gagal, 6 advisori pada 3 paket Symfony |
| `npm audit` | Lulus, 0 kerentanan |
| `npm run build` | Lulus |
| `php vendor/bin/pint --test` | Gagal, 28 berkas perlu pemformatan |
| Suite pada SQLite sementara | Gagal: 60 tes, 39 lulus, 5 gagal, 16 galat |
| Audit duplikasi token | Tidak tersedia; `jscpd` dan `asc dedup` tidak terpasang |
| Pemindaian sink leksikal | Tidak menemukan `eval`, eksekusi shell, SQL tanpa binding, atau Blade mentah pada kode sumber aplikasi |

Suite tidak dijalankan terhadap MySQL Laragon karena konfigurasi tes belum menjamin pemisahan basis data. SQLite sementara dibuat di luar repository dan dihapus setelah pemeriksaan.

## Acuan

- [Laravel 13 — Directory Structure](https://laravel.com/docs/13.x/structure): folder aplikasi bebas disusun sesuai domain, tetapi `Http` sebaiknya menjadi pintu masuk dan bukan tempat logika aplikasi.
- [Laravel 13 — Hashing](https://laravel.com/docs/13.x/hashing): gunakan bcrypt atau Argon2 dan verifikasi melalui `Hash::check()`.
- [Laravel 13 — Database Transactions](https://laravel.com/docs/13.x/database#database-transactions): kelompokkan penulisan terkait dalam transaksi agar dapat dibatalkan bersama.
- [Laravel 13 — Testing Environment](https://laravel.com/docs/13.x/testing#environment): konfigurasi tes harus dipisahkan melalui `phpunit.xml` atau `.env.testing`.

## Batas Perubahan Audit Ini

Audit ini tidak memindahkan folder, mengubah controller, memperbaiki tes, memformat PHP, memperbarui paket rentan, atau mengubah perilaku aplikasi. Pelaksanaan setiap tahap memerlukan persetujuan terpisah.

Sesuai prasyarat repository yang aktif saat audit dimulai, Laravel Boost dipasang sebagai dependensi pengembangan dan pedoman agen dibuat ulang. Perubahan persiapan tersebut terbatas pada `composer.json`, `composer.lock`, `AGENTS.md`, dan `boost.json`; perubahan kode aplikasi tetap belum dilakukan.
