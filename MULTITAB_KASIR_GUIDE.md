# Panduan Fitur Multi-Tab Kasir

## Deskripsi
Fitur ini memungkinkan kasir untuk membuka tab baru untuk membuat transaksi order online sambil tetap menjaga dashboard kasir tetap terbuka di tab utama. Kasir dapat dengan mudah berpindah antar tab untuk validasi pembayaran dan pesanan.

## Cara Menggunakan

### 1. Login ke Kasir
- Akses halaman login dengan URL: `/login`
- Masukkan kredensial kasir
- Klik tombol login

### 2. Dashboard Kasir
- Setelah login, Anda akan masuk ke **Dashboard Kasir**
- Di bagian atas halaman, terdapat tombol besar berwarna **Hijau** dengan icon window yang bertuliskan:
  ```
  ⊞ Buat Tab Order Baru
  ```

### 3. Membuka Tab Order Baru
- Klik tombol **"Buat Tab Order Baru"**
- Sistem akan membuka **tab/jendela baru** dengan halaman:
  - **Pilih Outlet** dan masukkan nomor telepon member
  - Halaman ini menjadi workspace untuk membuat transaksi order online

### 4. Membuat Transaksi di Tab Order
Di halaman order baru, Anda dapat:
- Memilih outlet laundry
- Memasukkan nomor telepon member
- Klik "Lanjutkan Pemesanan"
- Melengkapi detail pesanan:
  - Alamat pengiriman
  - Tipe layanan (Jemput & Antar / Ambil Sendiri)
  - Pilih paket dan masukkan berat

### 5. Tombol Kembali ke Kasir
Di halaman order, terdapat tombol **"← Kembali ke Kasir"** yang berwarna **kuning** di bagian atas kanan halaman.

Klik tombol ini untuk:
- Menutup tab order (jika berhasil)
- Atau navigasi langsung ke dashboard kasir

**Catatan:** Pesanan yang belum disimpan akan hilang ketika menutup tab.

### 6. Kembali ke Tab Kasir
Setelah menutup atau meninggalkan tab order, Anda dapat:
- Lihat tab kasir yang masih terbuka dengan dashboard utama
- Verifikasi pembayaran dari transaksi order
- Kelola status pesanan di dashboard

## Workflow Optimal

```
┌─────────────────────────────────────────────────────┐
│         Dashboard Kasir (Tab 1)                      │
│  ┌──────────────────────────────────────────────┐   │
│  │ [⊞ Buat Tab Order Baru]                      │   │
│  └──────────────────────────────────────────────┘   │
│  - Lihat statistik                                  │
│  - Monitoring antrian                               │
│  - Riwayat transaksi                                │
└─────────────────────────────────────────────────────┘
              │
              │ Klik tombol
              ↓
┌─────────────────────────────────────────────────────┐
│     Tab Order Baru (Tab 2)                           │
│  ┌──────────────────────────────────────────────┐   │
│  │ [← Kembali ke Kasir]                         │   │
│  └──────────────────────────────────────────────┘   │
│  - Pilih member                                     │
│  - Buat pesanan baru                                │
│  - Lengkapi detail                                  │
│  - Simpan pesanan                                   │
└─────────────────────────────────────────────────────┘
              │
              │ Klik tombol
              ↓
┌─────────────────────────────────────────────────────┐
│         Kembali ke Dashboard Kasir (Tab 1)          │
│  - Verifikasi pembayaran                            │
│  - Kelola status pesanan                            │
│  - Lihat update pesanan                             │
└─────────────────────────────────────────────────────┘
```

## Fitur-Fitur

### Dashboard Kasir
- ✓ Tombol "Buat Tab Order Baru" dengan styling menonjol
- ✓ Statistik transaksi hari ini
- ✓ Monitoring antrian
- ✓ Riwayat transaksi terbaru
- ✓ Quick action untuk mengedit transaksi

### Halaman Order Online
- ✓ Tombol "Kembali ke Kasir" untuk navigasi cepat
- ✓ Form pilih outlet dan member
- ✓ Form lengkap pembuatan pesanan
- ✓ Konfirmasi sebelum menutup tab

### JavaScript Integration
- ✓ `openOrderTab()` - Membuka tab baru dengan URL order online
- ✓ `closeOrderTab()` - Menutup tab order dengan konfirmasi
- ✓ Popup blocker detection
- ✓ Fallback ke navigasi biasa jika popup diblokir

## Kompatibilitas Browser

Fitur ini bekerja optimal di:
- ✓ Google Chrome / Chromium
- ✓ Firefox
- ✓ Edge
- ✓ Safari
- ✓ Opera

**Catatan:** Jika browser memblokir popup, Anda dapat menonaktifkan blocking di settings browser atau gunakan fallback navigation.

## Troubleshooting

### Masalah: Tab order tidak terbuka
**Solusi:**
1. Pastikan popup tidak diblokir di browser
2. Periksa pengaturan popup blocker
3. Refresh halaman dan coba lagi

### Masalah: Tombol "Kembali ke Kasir" tidak berfungsi
**Solusi:**
1. Gunakan tombol back browser (←)
2. Atau copy URL dashboard kasir secara manual
3. Tab akan otomatis menutup jika berhasil

### Masalah: Data pesanan hilang saat switch tab
**Solusi:**
1. Pastikan menyimpan pesanan sebelum meninggalkan tab
2. Klik tombol "Simpan Pesanan" atau submit form
3. Tunggu konfirmasi sebelum switch tab

## Tips Penggunaan

1. **Buka Tab di Monitor Terpisah** (jika ada)
   - Tab kasir di monitor utama untuk monitoring
   - Tab order di monitor kedua untuk input

2. **Gunakan Keyboard Shortcut**
   - Alt+Tab: Switch antar tab
   - Ctrl+W: Tutup tab

3. **Validasi Real-Time**
   - Lihat update pesanan langsung di dashboard kasir
   - Refresh halaman untuk update terbaru

4. **Backup Data**
   - Catat nomor invoice sebelum menutup tab
   - Pesanan otomatis tersimpan setelah submit

## Keamanan

- ✓ Semua akses dilindungi autentikasi
- ✓ Konfirmasi sebelum menutup tab dengan data
- ✓ Session tracking untuk multi-tab
- ✓ CSRF protection untuk form submit

---

**Versi:** 1.0  
**Tanggal:** Februari 2026  
**Status:** Aktif dan Siap Digunakan
