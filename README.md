# BakerySys

Sistem manajemen toko roti berbasis Laravel + Filament untuk mengelola:
- Master data produk, bahan baku, resep, user, dan role
- Produksi (pemakaian bahan baku, update stok)
- Penjualan/POS kasir
- Monitoring stok dan log inventori

## Tech Stack

- PHP 8.2+
- Laravel 11
- Filament 3
- MySQL/MariaDB (atau database lain yang didukung Laravel)
- Vite (build asset frontend)

## Fitur Utama

- Multi-panel Filament berdasarkan role:
  - Admin (`/admin`)
  - Produksi (`/produksi`)
  - Kasir (`/kasir`)
- Redirect otomatis berdasarkan role user
- POS untuk kasir
- Manajemen resep dan pemakaian bahan
- Dashboard/widget stok menipis
- Upload gambar produk (disk `public`, folder `products`)

## Struktur Role

Role yang digunakan di aplikasi:
- Administrator
- Staff Produksi
- Kasir

Middleware `RoleRedirect` akan membatasi akses panel agar user hanya masuk ke panel sesuai role.

## Quick Start

### 1) Clone dan masuk folder project

```bash
git clone <repo-url>
cd bakery-sys
```

### 2) Install dependency backend dan frontend

```bash
composer install
npm install
```

### 3) Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:
- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### 4) Migrasi dan seeding

```bash
php artisan migrate --seed
```

Seeder utama: `BakerySeeder` (dipanggil dari `DatabaseSeeder`).

### 5) Buat storage symlink

```bash
php artisan storage:link
```

### 6) Jalankan aplikasi

Terminal 1:
```bash
php artisan serve
```

Terminal 2 (opsional, untuk asset realtime saat development):
```bash
npm run dev
```

Untuk build produksi:
```bash
npm run build
```

## Akun Default (Seeder)

- Admin:
  - Email: `admin@bakery.com`
  - Password: `password`
- Staff Produksi:
  - Email: `produksi@bakery.com`
  - Password: `password`
- Kasir:
  - Email: `kasir@bakery.com`
  - Password: `password`

## Endpoint Akses

- Landing page: `/`
- Login default Laravel route (dialihkan ke admin): `/login`
- Panel Admin: `/admin`
- Panel Produksi: `/produksi`
- Panel Kasir: `/kasir`

Alias khusus:
- `/kasir/dashboard` -> redirect ke halaman POS kasir

## Perintah Penting

Clear cache jika ada masalah konfigurasi/routing/view:

```bash
php artisan optimize:clear
```

Jalankan test:

```bash
php artisan test
```

## Troubleshooting

### 1) Error "View [welcome] not found"

Penyebab umum: cache konfigurasi masih menyimpan path lama (misalnya folder project dipindah/rename).

Solusi:

```bash
php artisan optimize:clear
```

Verifikasi path view saat ini:

```bash
php artisan tinker --execute="dump(config('view.paths'));"
```

### 2) Upload gambar lambat / stuck

Yang sudah diterapkan di project:
- Konfigurasi upload disederhanakan agar lebih stabil
- Pengaturan temporary upload Livewire dikembalikan ke default

Jika masih lambat:
- Coba file gambar lebih kecil
- Hard refresh browser
- Jalankan ulang server `php artisan serve`

### 3) Gambar tidak tampil

- Pastikan `php artisan storage:link` sudah dijalankan
- Pastikan `APP_URL` di `.env` sesuai URL akses aplikasi

## Catatan Development

- Project menggunakan resource/page/widget Filament untuk modul utama.
- Migrations sudah mencakup master table, transaction table, indeks performa, dan kolom customer name pada sales.
- Jika berpindah lokasi folder project di Windows, selalu jalankan `php artisan optimize:clear` setelah pindah.

## Lisensi

Proyek ini mengikuti lisensi dari dependency utamanya (Laravel dan paket terkait). Tambahkan lisensi internal tim/perusahaan jika diperlukan.
