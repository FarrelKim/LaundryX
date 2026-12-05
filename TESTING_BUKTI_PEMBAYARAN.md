# Testing Guide - Fitur Verifikasi Bukti Pembayaran

## 🎯 Objective
Verify that payment proof verification feature works correctly:
1. Kasir dapat melihat bukti pembayaran di dashboard
2. Kasir dapat membuka bukti dalam modal
3. Kasir dapat mengkonfirmasi bukti pembayaran
4. Status berubah otomatis menjadi LUNAS
5. Transaksi ditandai sebagai dibayar

---

## 🧪 Test Cases

### Test 1: View Payment Proof in Dashboard
**Purpose:** Verify payment proof section displays in dashboard

**Prerequisites:**
- Login sebagai kasir
- Sudah ada OrderOnline dengan:
  - bukti_pembayaran filled (not null)
  - status_pembayaran = 'belum_bayar'
  - terkait transaksi dengan dibayar = 'no'

**Steps:**
1. Go to Dashboard Kasir (URL: `/kasir/dashboard`)
2. Scroll ke bagian "Bukti Pembayaran Menunggu Verifikasi" (left side)
3. Verify pesanan dengan bukti muncul di list

**Expected Result:**
- Section "Bukti Pembayaran Menunggu Verifikasi" tampil
- List menampilkan:
  - Kode order: ✅
  - Nama member: ✅
  - Tanggal order: ✅
  - Badge "Ada Bukti": ✅
  - Tombol "Lihat" dan "Verifikasi": ✅

**Pass/Fail:** _____

---

### Test 2: Open Payment Proof Modal
**Purpose:** Verify modal opens and displays bukti pembayaran

**Prerequisites:**
- Complete Test 1
- Bukti pembayaran file exists di storage

**Steps:**
1. Klik tombol "Lihat" pada pesanan dengan bukti
2. Modal window terbuka
3. Verifikasi gambar bukti pembayaran tampil

**Expected Result:**
- Modal muncul dengan judul "Bukti Pembayaran - [KODE_ORDER]"
- Gambar bukti pembayaran tampil dengan ukuran optimal
- Tombol "Tutup" di kiri modal footer
- Tombol "Konfirmasi & Tandai Lunas" di kanan modal footer
- Gambar responsive dan tidak terlalu besar

**Pass/Fail:** _____

---

### Test 3: Verify Payment Proof from Modal
**Purpose:** Test verifikasi bukti pembayaran dari modal

**Prerequisites:**
- Complete Test 2
- Modal sudah terbuka

**Steps:**
1. Klik tombol "Konfirmasi & Tandai Lunas" di modal
2. Confirmation dialog muncul: "Konfirmasi bukti pembayaran dan tandai transaksi sebagai LUNAS?"
3. Klik "OK" atau "Cancel" untuk test cancel
4. Jika OK, lanjut ke step 5
5. Verifikasi success message muncul
6. Verifikasi modal tutup
7. Verifikasi dashboard ter-refresh

**Expected Result:**
- Confirmation dialog muncul
- Jika Cancel: tidak ada perubahan, modal tetap terbuka
- Jika OK:
  - Success message: "✅ Bukti pembayaran berhasil diverifikasi! Status pesanan [KODE] sekarang adalah LUNAS."
  - Modal tutup otomatis
  - Dashboard ter-refresh
  - Pesanan tidak lagi tampil di section "Bukti Pembayaran"
  - Pesanan tampil di section "Transaksi Terbaru" dengan status "Lunas"

**Pass/Fail:** _____

---

### Test 4: Database State After Verification
**Purpose:** Verify database updated correctly

**Prerequisites:**
- Complete Test 3
- Punya akses database

**Steps:**
1. Buka database tool (Laravel Tinker / DB client)
2. Query pesanan yang baru di-verify:
   ```sql
   SELECT id, kode_order, status_pembayaran, tgl_pembayaran_dikonfirmasi FROM order_onlines WHERE id = [PESANAN_ID];
   SELECT id, dibayar, tgl_bayar FROM tb_transaksi WHERE id_order_online = [PESANAN_ID];
   ```
3. Verifikasi values sudah berubah

**Expected Result:**
- order_onlines.status_pembayaran = 'lunas' ✅
- order_onlines.tgl_pembayaran_dikonfirmasi = [tanggal sekarang] ✅
- tb_transaksi.dibayar = 'yes' ✅
- tb_transaksi.tgl_bayar = [tanggal sekarang] ✅

**Pass/Fail:** _____

---

### Test 5: Verify from Detail Page
**Purpose:** Test verifikasi dari halaman detail transaksi

**Prerequisites:**
- Ada OrderOnline lain dengan bukti pembayaran belum diverifikasi

**Steps:**
1. Go to Daftar Transaksi Kasir
2. Klik edit/detail transaksi dengan bukti pembayaran
3. Scroll ke sidebar kanan
4. Lihat section "Bukti Pembayaran (Order: [KODE])"
5. Lihat tombol "Verifikasi Bukti & Tandai Lunas"
6. Klik tombol
7. Confirmation dialog muncul
8. Klik OK
9. Verifikasi success message dan perubahan status

**Expected Result:**
- Tombol "Verifikasi Bukti & Tandai Lunas" visible
- Confirmation dialog muncul
- Success message muncul
- Status pembayaran updated to "Lunas"
- Page ter-refresh

**Pass/Fail:** _____

---

### Test 6: Double Verification Prevention
**Purpose:** Verify sistem prevent double verification

**Prerequisites:**
- Ada pesanan sudah di-verify (status = lunas)

**Steps:**
1. Try akses halaman detail transaksi yang sudah lunas
2. Scroll ke section bukti pembayaran
3. Try klik tombol "Verifikasi" lagi

**Expected Result:**
- Tombol "Verifikasi" tidak visible (atau disabled)
- Atau jika diklik, error message: "Transaksi sudah ditandai sebagai dibayar"
- Tidak ada perubahan di database

**Pass/Fail:** _____

---

### Test 7: Authorization Check
**Purpose:** Verify kasir hanya bisa verify pesanan outlet-nya

**Prerequisites:**
- Ada 2 kasir dari outlet berbeda

**Steps:**
1. Login sebagai Kasir Outlet A
2. Lihat pesanan dari Outlet A dengan bukti
3. Try buka detail pesanan dari Outlet B (different URL)
4. Cek apakah bisa buka atau ada authorization error

**Expected Result:**
- Kasir Outlet A hanya bisa see pesanan Outlet A
- Try access pesanan Outlet B: error 403 Unauthorized atau tidak tampil
- Admin dapat access semua pesanan semua outlet

**Pass/Fail:** _____

---

### Test 8: Empty State
**Purpose:** Test UI saat tidak ada bukti pembayaran menunggu verifikasi

**Prerequisites:**
- Semua pesanan sudah di-verify

**Steps:**
1. Go to Dashboard Kasir
2. Scroll ke section "Bukti Pembayaran Menunggu Verifikasi"

**Expected Result:**
- Section menampilkan message: "Semua bukti pembayaran sudah diverifikasi ✅"
- Card tetap visible tapi dengan info success

**Pass/Fail:** _____

---

### Test 9: Missing File Handling
**Purpose:** Test UI behavior saat bukti file missing

**Prerequisites:**
- Ada OrderOnline dengan bukti_pembayaran path tapi file tidak ada di storage

**Steps:**
1. Go to Dashboard (list should still show)
2. Klik "Lihat"
3. Lihat apa yang terjadi saat file missing

**Expected Result:**
- Either:
  - Gambar placeholder muncul (alt text)
  - Or error message yang user-friendly
- Tombol verifikasi tetap berfungsi

**Pass/Fail:** _____

---

### Test 10: Multiple Pesanan Verification
**Purpose:** Test verifikasi multiple pesanan berturut-turut

**Prerequisites:**
- Ada 3+ pesanan dengan bukti berbeda

**Steps:**
1. Go to Dashboard
2. Verify pesanan 1: Klik "Lihat" → Klik "Konfirmasi" → OK
3. Dashboard ter-refresh
4. Verify pesanan 2: Klik "Lihat" → Klik "Konfirmasi" → OK
5. Dashboard ter-refresh
6. Repeat untuk pesanan 3

**Expected Result:**
- Setiap verifikasi berjalan lancar
- Setiap success message muncul
- Dashboard selalu ter-refresh
- Counter "Bukti Pembayaran Menunggu Verifikasi" berkurang
- Pesanan lama tidak tampil di akhir

**Pass/Fail:** _____

---

## 📊 Test Summary

| Test # | Name | Status | Notes |
|--------|------|--------|-------|
| 1 | View Payment Proof in Dashboard | _____ | |
| 2 | Open Payment Proof Modal | _____ | |
| 3 | Verify Payment Proof from Modal | _____ | |
| 4 | Database State After Verification | _____ | |
| 5 | Verify from Detail Page | _____ | |
| 6 | Double Verification Prevention | _____ | |
| 7 | Authorization Check | _____ | |
| 8 | Empty State | _____ | |
| 9 | Missing File Handling | _____ | |
| 10 | Multiple Pesanan Verification | _____ | |

---

## 🔍 Debugging Tips

### Jika section "Bukti Pembayaran" tidak muncul
```bash
# Check apakah ada data dengan bukti
mysql> SELECT COUNT(*) FROM order_onlines WHERE bukti_pembayaran IS NOT NULL AND status_pembayaran != 'lunas';

# Check migration sudah jalan
php artisan migrate:status | grep tgl_pembayaran
```

### Jika modal tidak terbuka
```bash
# Check browser console (F12)
# Look for JavaScript errors
# Verify Bootstrap JS loaded

# Check HTML memiliki modal dengan correct ID
grep -n "buktiModal" resources/views/kasir/dashboard.blade.php
```

### Jika verifikasi gagal
```bash
# Check logs
tail -f storage/logs/laravel.log

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo()
```

### Test dengan Tinker
```bash
php artisan tinker

# View pesanan dengan bukti
>>> $order = App\Models\OrderOnline::whereNotNull('bukti_pembayaran')->first();
>>> $order->bukti_pembayaran
>>> $order->status_pembayaran

# View transaksi terkait
>>> $order->transaksi
>>> $order->transaksi->dibayar

# Manually test verification
>>> $transaksi = $order->transaksi;
>>> $transaksi->dibayar === 'yes' ? 'Already verified' : 'Not verified'
```

---

## ✅ Acceptance Criteria

- [ ] Test 1-10 semua PASS
- [ ] Database state correct setelah setiap verifikasi
- [ ] Success messages clear dan informative
- [ ] Error handling graceful (tidak error 500)
- [ ] Authorization working correctly
- [ ] UI responsive di mobile/tablet
- [ ] Performance acceptable (page load < 2s)
- [ ] No console errors
- [ ] Logs show proper tracking

---

**Testing Date:** _____  
**Tested By:** _____  
**Overall Result:** PASS / FAIL  
**Notes:** _____

---

## 🚀 Sign-Off Checklist

- [ ] All tests completed and passed
- [ ] Bug fixes applied (if any)
- [ ] Feature tested on different browsers (Chrome, Firefox, Safari)
- [ ] Feature tested on mobile device
- [ ] Documentation reviewed and updated
- [ ] Ready for production deployment
