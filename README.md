# Bank Sampah (Laravel 11)

## Instalasi
```bash
composer create-project laravel/laravel bank-sampah
cd bank-sampah
# salin isi folder ini (app, database, resources, routes) ke project, timpa file yang sama
```
Atur `.env` (database), lalu:
```bash
php artisan migrate --seed
php artisan serve
```
Login: `petugas01@banksampah.id` / `petugas01`

## Catatan
- Tailwind, Alpine.js, Chart.js dimuat via CDN (tanpa build npm).
- Tombol **PDF** memakai cetak browser (Save as PDF); **Excel** mengekspor CSV.
  Untuk file asli, pasang `barryvdh/laravel-dompdf` dan `maatwebsite/excel`.
- Rute Laravel 11 sudah memakai middleware `auth`; pastikan `bootstrap/app.php` default (redirect guest ke route `login`).
