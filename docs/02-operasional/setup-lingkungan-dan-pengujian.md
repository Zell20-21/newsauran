# Lingkungan Kerja dan Pengujian SAURAN

## Kebutuhan

- PHP 8.3 atau lebih baru
- Composer 2
- Node.js dan npm
- MySQL atau MariaDB untuk aplikasi
- SQLite untuk pengujian otomatis

## Persiapan

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
npm run build
```

Laragon dapat melayani aplikasi tanpa `php artisan serve`. Arahkan akar situs ke folder `public`.

## Konfigurasi

Atur koneksi MySQL dalam `.env`, lalu isi kredensial awal hanya ketika seeder perlu membuat akun baru:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sauran
DB_USERNAME=root
DB_PASSWORD=

SAURAN_SEED_KWARRAN_PASSWORD=
SAURAN_SEED_ASESOR_PASSWORD=
```

Jika nilai kredensial seeder kosong, seeder membuat kata sandi acak untuk baris baru. Seeder tidak menimpa hash akun asesor yang sudah ada.

## Tembolok Data Publik

Kategori, indikator, dan daftar ranting pada halaman publik disimpan selama 15 menit. Seeder membersihkan kunci terkait setelah mengubah data master. Pembersihan manual:

```bash
php artisan cache:clear
```

Dasbor privat tidak memakai data contoh ketika basis data gagal.

## Pengujian

`phpunit.xml` memaksa koneksi SQLite dalam memori. Tes tidak membaca atau menulis basis data MySQL Laragon.

```bash
php artisan test --compact
php artisan test --compact --order-by=random
```

Kumpulan tes memakai `RefreshDatabase` dan `SauranDatabaseSeeder`. Setiap tes berjalan di dalam transaksi yang dibatalkan setelah selesai.

Pemeriksaan lain:

```bash
php vendor/bin/pint --test
composer audit
npm audit
npm run build
```

## Migrasi

Migrasi `add_unique_assessment_key_to_app_md_penilaian_table` memerlukan data tanpa duplikasi pada kombinasi instansi, indikator, dan periode. Periksa dan selesaikan duplikasi sebelum menjalankan migrasi pada lingkungan lain.
