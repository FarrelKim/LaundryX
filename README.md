# Cuci In — Sistem Pengelolaan Laundry

Aplikasi berbasis web untuk mengelola operasional laundry multi-outlet, mulai dari pesanan pelanggan hingga transaksi, pembayaran, dan laporan.

## Tangkapan layar desktop

Resolusi tangkapan layar: **1440 × 1000**.

### Beranda

![Tampilan beranda Cuci In pada desktop](screenshots/beranda-desktop.png)

### Pemesanan online

![Tampilan halaman pemesanan online pada desktop](screenshots/pesanan-online-desktop.png)

## Fitur

- **Multi-role:** dashboard dan alur kerja untuk admin, kasir, owner, dan pelanggan.
- **Operasional laundry:** kelola outlet, member, paket layanan, transaksi, dan status proses cucian.
- **Pemesanan online:** pelanggan dapat membuat pesanan, melihat detail pesanan, dan mengunggah bukti pembayaran.
- **Pembayaran:** kasir dapat memverifikasi pembayaran dan bukti transfer.
- **Loyalty member:** pencatatan poin dan tingkatan member.
- **Dashboard dan notifikasi:** ringkasan operasional, aktivitas transaksi, serta pemberitahuan.
- **Laporan:** filter transaksi dan ekspor laporan dalam format Excel atau PDF.
- **Struk:** tampilan cetak struk transaksi.

## Teknologi

- PHP 8.2+
- Laravel 12
- SQLite (konfigurasi awal; dapat disesuaikan ke MySQL)
- Node.js dan npm untuk aset frontend (Vite)
- Composer untuk dependency PHP

## Menjalankan secara lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang. Dari direktori proyek, jalankan di PowerShell:

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force | Out-Null
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka alamat yang ditampilkan oleh `php artisan serve` (biasanya `http://127.0.0.1:8000`).

Untuk mengisi database dengan data contoh lokal, jalankan:

```powershell
php artisan db:seed
```

> **Penting:** data akun contoh dari seeder hanya untuk pengembangan lokal. Tinjau dan ubah akun maupun kredensial sebelum aplikasi digunakan atau dipublikasikan di lingkungan lain.

### Menggunakan MySQL

Ubah `DB_CONNECTION` dan nilai `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` di `.env`, lalu jalankan `php artisan migrate`.

## Pengujian

```powershell
php artisan test
```

## Dokumentasi fitur

- [Indeks dokumentasi](INDEX_DOCUMENTATION.md)
- [Fitur pemesanan online](README_ORDERONLINE_FEATURES.md)
- [Fitur multi-tab](README_MULTITAB_FEATURES.md)
- [Fitur bukti pembayaran](README_BUKTI_PEMBAYARAN.md)
