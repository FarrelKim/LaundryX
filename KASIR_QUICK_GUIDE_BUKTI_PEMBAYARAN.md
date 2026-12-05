# QUICK REFERENCE - Verifikasi Bukti Pembayaran

## 🎯 Apa yang Baru?

Sekarang kasir bisa **lihat dan verifikasi bukti pembayaran langsung dari dashboard** tanpa perlu ke halaman detail transaksi.

---

## 📍 Di Mana Fiturnya?

### Dashboard Kasir - Kolom Kiri

```
┌─────────────────────────────────────────┐
│  📸 Bukti Pembayaran Menunggu          │
│     Verifikasi (3)                      │
├─────────────────────────────────────────┤
│                                         │
│  📦 Pesanan #001 - Budi Santoso        │
│  📸 Ada Bukti                          │
│  [Lihat] [Verifikasi]                  │
│                                         │
│  📦 Pesanan #002 - Ani Wijaya          │
│  📸 Ada Bukti                          │
│  [Lihat] [Verifikasi]                  │
│                                         │
│  📦 Pesanan #003 - Siti Nurhaliza      │
│  📸 Ada Bukti                          │
│  [Lihat] [Verifikasi]                  │
│                                         │
└─────────────────────────────────────────┘
```

---

## ✅ Cara Verifikasi Bukti Pembayaran

### Cara 1: Dari Dashboard (Paling Cepat) 🚀

#### Step 1: Buka Dashboard Kasir
```
URL: /kasir/dashboard
atau klik "Dashboard" di sidebar
```

#### Step 2: Cari Section "Bukti Pembayaran Menunggu Verifikasi"
Section ini ada di kolom kiri, berwarna KUNING dengan icon 📸

#### Step 3: Klik Tombol "Lihat"
Modal akan terbuka menampilkan bukti pembayaran

```
┌──────────────────────────────────────────┐
│  Bukti Pembayaran - Pesanan #001        │
├──────────────────────────────────────────┤
│                                          │
│           [Gambar Bukti Pembayaran]      │
│                                          │
│           Size: 500x500 (responsive)     │
│                                          │
├──────────────────────────────────────────┤
│  [Tutup]      [Konfirmasi & Tandai Lunas]
└──────────────────────────────────────────┘
```

#### Step 4: Verifikasi Bukti Pembayaran
Lihat gambar dengan teliti apakah:
- ✅ Jumlah transfer sesuai harga pesanan
- ✅ Nama penerima sesuai (nama laundry atau outlet)
- ✅ Tanggal transfer masuk akal
- ✅ Format transfer valid (transfer bank, e-wallet, etc)

#### Step 5: Klik "Konfirmasi & Tandai Lunas"
Tombol ini ada di kanan bawah modal

#### Step 6: Konfirmasi Dialog
Dialog akan bertanya:
```
Konfirmasi bukti pembayaran dan tandai transaksi sebagai LUNAS?

[Batal]  [OK]
```

Klik **OK** untuk lanjut

#### Step 7: Proses Verifikasi
Sistem akan:
- ✅ Tandai transaksi sebagai DIBAYAR
- ✅ Catat tanggal pembayaran dikonfirmasi
- ✅ Ubah status pesanan menjadi LUNAS
- ✅ Kirim notifikasi ke member (opsional)

#### Step 8: Success Message
Pesan akan muncul:
```
✅ Bukti pembayaran berhasil diverifikasi!
   Status pesanan #001 sekarang adalah LUNAS.
```

Modal akan tutup otomatis.

#### Step 9: Dashboard Ter-refresh
- Section "Bukti Pembayaran" akan ter-refresh
- Pesanan yang sudah diverifikasi akan hilang dari list
- Pesanan akan muncul di section "Transaksi Terbaru" dengan status LUNAS

---

### Cara 2: Dari Halaman Detail Transaksi

#### Step 1: Go to Daftar Transaksi
```
Sidebar → Transaksi → Daftar Transaksi
URL: /kasir/transaksi
```

#### Step 2: Cari Pesanan dengan Bukti Pembayaran
Cari pesanan yang status_pembayaran = "Belum Dibayar" dan ada bukti file

#### Step 3: Klik Edit / Detail Pesanan
Halaman detail akan terbuka

#### Step 4: Scroll ke Sidebar Kanan
Di sidebar kanan akan ada section "Bukti Pembayaran"

```
┌─────────────────────────────────┐
│  📸 Bukti Pembayaran            │
│     Order: #001                 │
├─────────────────────────────────┤
│                                 │
│  [Gambar preview bukti]         │
│                                 │
│  [Lihat Ukuran Penuh]           │
│                                 │
│  [Verifikasi Bukti & Tandai     │
│   Lunas]                        │
│                                 │
└─────────────────────────────────┘
```

#### Step 5: Klik "Verifikasi Bukti & Tandai Lunas"

#### Step 6: Konfirmasi & Proses
Sama seperti Cara 1 Step 6-9

---

## ⚡ Tombol-Tombol & Fungsinya

### Dashboard Section

| Tombol | Fungsi | Warna |
|--------|--------|-------|
| **Lihat** | Buka modal untuk lihat bukti pembayaran besar | 🔵 Biru (Info) |
| **Verifikasi** | Langsung pergi ke halaman detail transaksi | 🟢 Hijau (Primary) |

### Modal

| Tombol | Fungsi | Warna |
|--------|--------|-------|
| **Tutup** | Tutup modal tanpa verifikasi | ⚪ Abu (Secondary) |
| **Konfirmasi & Tandai Lunas** | Submit verifikasi ke server | 🟢 Hijau (Success) |

### Detail Page

| Tombol | Fungsi | Warna |
|--------|--------|-------|
| **Lihat Ukuran Penuh** | Buka modal untuk lihat bukti besar | 🔵 Biru (Info) |
| **Verifikasi Bukti & Tandai Lunas** | Submit verifikasi ke server | 🟢 Hijau (Success) |

---

## ⚠️ Hal-Hal Yang Perlu Diperhatikan

### ❌ JANGAN Verifikasi Jika:

1. **Jumlah tidak sesuai**
   - Transfer amount ≠ harga pesanan
   - Contoh: pesanan 100.000 tapi transfer 50.000

2. **Nama penerima salah**
   - Bukan nama outlet atau nama pemilik
   - Contoh: transfer ke nama orang lain

3. **Tanggal tidak logis**
   - Tanggal transfer jauh di masa lalu
   - Tanggal transfer di masa depan

4. **Format tidak jelas**
   - Bukti buram/tidak terbaca
   - Bukti tidak lengkap
   - Bukti mencurigakan/palsu

5. **Duplikat pembayaran**
   - Member sudah membayar tapi kirim bukti lagi
   - Cek history pembayaran sebelum verifikasi

### ✅ PASTIKAN Sebelum Verifikasi:

- [ ] Login sebagai kasir
- [ ] Bukti pembayaran terlihat dengan jelas
- [ ] Jumlah sesuai dengan harga pesanan
- [ ] Nama penerima sesuai dengan outlet
- [ ] Tanggal pembayaran masuk akal
- [ ] Member belum pernah membayar order ini sebelumnya

---

## 🔍 Cara Verifikasi Bukti

### Checklist Bukti Pembayaran:

```
Saat lihat bukti transfer:

☐ Jumlah uang sesuai harga pesanan?
  Contoh: Harga = 100.000, Transfer = 100.000
  
☐ Nama penerima sesuai dengan laundry?
  Contoh: "PT ABC Laundry" atau nama outlet
  
☐ Tanggal transfer masuk akal?
  Contoh: Tanggal = 1 Februari 2026 (hari ini atau kemarin)
  
☐ Jenis transfer valid?
  Contoh: Transfer bank, e-wallet, COD bukti
  
☐ Bukti terlihat jelas dan tidak buram?
  Contoh: Screenshot jelas, tidak blur, bisa dibaca semua teks
  
☐ Member belum pernah bayar order ini?
  Contoh: Cek di history pembayaran member
  
☐ Status pesanan masih "Belum Dibayar"?
  Contoh: Belum ada bukti dari member lain
```

---

## 📊 Apa Yang Berubah Setelah Verifikasi?

### Sebelum Verifikasi:
```
Status Pesanan:     Belum Dibayar ❌
Status Pembayaran:  Belum Dibayar
Bukti Pembayaran:   Ada gambar (menunggu konfirmasi)
Section Dashboard:  Tampil di "Bukti Pembayaran Menunggu Verifikasi"
```

### Setelah Verifikasi:
```
Status Pesanan:     Lunas ✅
Status Pembayaran:  Lunas
Tanggal Dikonfirmasi: 1 Februari 2026 14:30
Bukti Pembayaran:   Verified (ditandai sebagai dikonfirmasi)
Section Dashboard:  Hilang dari "Bukti Pembayaran", muncul di "Transaksi Terbaru"
Member Notification: Pesanan sudah dibayar/verified
```

---

## 🆘 Masalah Umum

### Q: Kenapa section "Bukti Pembayaran" tidak tampil?
**A:** Kemungkinan:
- Belum ada pesanan dengan bukti pembayaran
- Semua bukti sudah diverifikasi
- Coba refresh halaman (F5)

### Q: Kenapa bukti pembayaran tidak muncul di modal?
**A:** Kemungkinan:
- File bukti hilang/dihapus dari storage
- Atau ada error di upload
- Hubungi IT untuk check storage folder

### Q: Bisa kah membatalkan verifikasi?
**A:** Tidak. Setelah dikonfirmasi, statusnya tetap LUNAS. 
Jika ada kesalahan, hubungi admin untuk rollback.

### Q: Bagaimana jika jumlah pembayaran kurang?
**A:** JANGAN verifikasi. Hubungi member untuk membayar kekurangannya, baru verifikasi setelah pembayaran lengkap.

### Q: Jika ada verifikasi yang keliru?
**A:** Hubungi admin/supervisor untuk:
- Revert status ke "Belum Dibayar"
- Log history verifikasi
- Investigasi kesalahan

---

## 🕐 Average Time Per Verification

| Aktivitas | Waktu |
|-----------|-------|
| Lihat modal | 3 detik |
| Verifikasi bukti | 5-10 detik |
| Confirm dialog | 2 detik |
| Total per pesanan | **10-15 detik** |

Dengan 10 pesanan = ~2 menit

---

## 📝 Shortcut Keys

| Aksi | Shortcut |
|------|----------|
| Buka Dashboard | `Alt + D` (jika dikonfigurasi) |
| Buka Modal | Click "Lihat" atau `Enter` |
| Tutup Modal | `Esc` atau click "Tutup" |
| Submit Form | `Enter` di dalam modal |
| Confirm Dialog | `Alt + O` atau click "OK" |

---

## 🚀 Pro Tips

1. **Batch Verification:** Verifikasi multiple pesanan dari dashboard lebih cepat daripada dari detail page

2. **Visual Inspection:** Selalu lihat bukti dengan jelas, jangan terburu-buru

3. **Double-Check:** Jika jumlah uang tidak sesuai, JANGAN verifikasi

4. **Member Notification:** Member akan dapat notifikasi bahwa pembayaran sudah diverifikasi (jika fitur notifikasi aktif)

5. **Report Integration:** Pesanan yang sudah lunas akan masuk ke laporan keuangan harian

---

## 📞 Support & Help

**Jika ada pertanyaan atau masalah:**
- Ask di WhatsApp group kasir
- Contact admin/supervisor
- Check documentation: BUKTI_PEMBAYARAN_VERIFICATION_DOCS.md

---

**SELAMAT BEKERJA! 🎉**

Verifikasi bukti pembayaran sekarang lebih mudah dan cepat dari dashboard!

---

*Last Updated: Februari 1, 2026*  
*Version: 1.0*
