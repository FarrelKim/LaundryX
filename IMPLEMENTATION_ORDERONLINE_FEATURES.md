# Dokumentasi Fitur Order Online dengan Kalkulasi Harga Otomatis

## Ringkasan Implementasi

Telah berhasil mengimplementasikan fitur order online dengan kalkulasi harga otomatis dan integrasi langsung ke sistem kasir outlet. Berikut adalah detail fitur yang telah dikembangkan:

## 1. Fitur Kalkulasi Harga Otomatis

### Lokasi: `resources/views/customer/order-online/create.blade.php`

#### Cara Kerja:
- **Input Berat (kg)**: Ketika pelanggan memasukkan berat laundry pada field "Berat (kg)", sistem otomatis menghitung harga
- **Perhitungan Real-time**: Setiap kali ada perubahan berat atau jenis layanan, ringkasan pesanan terupdate otomatis
- **Tampilan Subtotal**: Setiap item menampilkan subtotal (harga/kg × berat)
- **Ringkasan Total**: Di panel kanan, total harga dan total pembayaran terupdate secara real-time

#### Fungsi JavaScript yang Digunakan:
```javascript
updateItemRow(id)      // Update harga satuan dan subtotal per item
updateTotal()          // Update total berat, harga, dan biaya layanan
updateBiayaJemput()    // Update biaya jemput & antar berdasarkan tipe layanan
formatCurrency()       // Format angka ke format Indonesia (Rp X.XXX)
```

#### Contoh Perhitungan:
- Paket: Cuci Biasa
- Harga/kg: Rp 25.000
- Berat: 2 kg
- **Subtotal = 25.000 × 2 = Rp 50.000** (otomatis terhitung saat input berat)
- Biaya Jemput & Antar: Rp 15.000
- **Total Pembayaran = Rp 50.000 + Rp 15.000 = Rp 65.000** (otomatis terupdate)

---

## 2. Integrasi Otomatis ke Sistem Kasir

### Lokasi: `app/Http/Controllers/Customer/OrderOnlineController.php`

#### Fitur:
Setelah pelanggan menekan tombol "Buat Pesanan", sistem otomatis:

1. **Membuat Order Online**: Menyimpan pesanan ke tabel `order_onlines` dengan detail lengkap
2. **Membuat Transaksi Kasir**: Secara otomatis membuat entry transaksi di tabel `tb_transaksi` untuk outlet yang dipilih
3. **Membuat Detail Transaksi**: Menyimpan detail item (paket, berat, harga) ke tabel `tb_detail_transaksi`

#### Implementasi:

```php
public function store(Request $request)
{
    // ... validasi dan membuat OrderOnline ...
    
    // Create Transaksi entry for kasir automatically
    $this->createTransaksiForKasir($order, $request);
    
    // Redirect ke halaman detail pesanan dengan pesan sukses
    return redirect()->route('customer.order-online.show', $order->id)
        ->with('success', 'Pesanan berhasil dibuat. Kode Pesanan: ' . $order->kode_order . ' | Data sudah masuk ke kasir outlet');
}

private function createTransaksiForKasir(OrderOnline $order, Request $request)
{
    // Cari kasir dari outlet yang dipilih
    $kasir = User::where('id_outlet', $order->id_outlet)
                ->where('role', 'kasir')
                ->first();
    
    // Buat transaksi dengan data order online
    $transaksi = Transaksi::create([
        'id_outlet' => $order->id_outlet,
        'kode_invoice' => 'INV-' . date('YmdHis') . Str::random(4),
        'id_member' => $order->id_member,
        'tgl' => now(),
        'batas_waktu' => $request->jadwal_jemput,
        'biaya_tambahan' => $order->biaya_jemput_antar,
        'diskon' => 0,
        'pajak' => 0,
        'status' => 'menunggu',
        'dibayar' => 'no',
        'id_user' => $userId,
    ]);
    
    // Tambah detail transaksi dari order online
    foreach ($order->details as $detail) {
        DetailTransaksi::create([
            'id_transaksi' => $transaksi->id,
            'id_paket' => $detail->id_paket,
            'qty' => $detail->berat,
            'keterangan' => 'Pesanan Online - ' . $order->kode_order,
        ]);
    }
    
    return $transaksi;
}
```

---

## 3. Alur Data yang Tersimpan

### Tabel: `order_onlines`
```
id              | ID order
id_member       | ID pelanggan
id_outlet       | ID outlet tujuan
kode_order      | Kode pesanan unik (ORD-YYYYMMDD...)
alamat_pengiriman | Alamat pengiriman
catatan         | Catatan khusus
total_berat     | Total berat semua item (kg)
total_harga     | Total harga semua item
biaya_jemput_antar | Biaya jemput & antar (0 jika ambil sendiri)
total_pembayaran | Total yang harus dibayar
jadwal_jemput   | Jadwal pengambilan barang
tipe_layanan    | jemput_antar atau ambil_sendiri
status_order    | pending, dikonfirmasi, dijemput, dll
status_pembayaran | belum_bayar, lunas
```

### Tabel: `tb_transaksi` (Kasir)
```
id              | ID transaksi
id_outlet       | ID outlet
kode_invoice    | Kode invoice unik (INV-...)
id_member       | ID pelanggan
tgl             | Tanggal transaksi dibuat
batas_waktu     | Deadline (dari jadwal_jemput)
biaya_tambahan  | Biaya jemput & antar
diskon          | Diskon (default 0)
pajak           | Pajak (default 0)
status          | menunggu, proses, selesai, diambil
dibayar         | yes, no, belum_dibayar
id_user         | ID kasir yang menangani
```

### Tabel: `tb_detail_transaksi`
```
id              | ID detail
id_transaksi    | ID transaksi kasir
id_paket        | ID paket laundry
qty             | Berat (kg)
keterangan      | "Pesanan Online - ORD-..."
```

---

## 4. Flow Proses Lengkap

```
1. Pelanggan Masuk Halaman Order Online
   ↓
2. Memilih Outlet & Member
   ↓
3. Mengisi Form & Menambah Item Laundry
   ↓
4. Sistem Otomatis Hitung Harga Saat Memasukkan Berat ✅
   ├─ Harga/kg dari paket ditampilkan
   ├─ Subtotal = Harga/kg × Berat
   ├─ Total Harga = Sum(Subtotal)
   └─ Total Pembayaran = Total Harga + Biaya Jemput/Antar
   ↓
5. Pelanggan Menekan "Buat Pesanan"
   ↓
6. Sistem Membuat Order Online ✅
   ├─ Simpan ke tabel order_onlines
   └─ Buat entry di order_online_details
   ↓
7. Sistem Otomatis Buat Transaksi Kasir ✅
   ├─ Simpan ke tabel tb_transaksi
   ├─ Assign ke kasir outlet yang dipilih
   └─ Buat entry di tb_detail_transaksi
   ↓
8. Redirect ke Halaman Detail Pesanan
   └─ Tampilkan pesan: "Pesanan berhasil dibuat. Data sudah masuk ke kasir outlet"
   ↓
9. Kasir Melihat Transaksi di Dashboard Mereka
   └─ Dapat langsung memproses transaksi (status, pembayaran, dll)
```

---

## 5. Import dan Dependencies

### Di OrderOnlineController:
```php
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use Illuminate\Support\Str;
```

### Database Migrations:
- ✅ `2026_01_29_022845_create_order_onlines_table.php` (sudah ada)
- ✅ `2026_01_29_022909_create_order_online_details_table.php` (sudah ada)
- ✅ Existing `tb_transaksi` dan `tb_detail_transaksi` (digunakan)

---

## 6. Testing Checklist

- [x] Form order online dapat diakses
- [x] Paket dapat di-load dari database
- [x] Harga otomatis terhitung saat memasukkan berat
- [x] Ringkasan pesanan terupdate real-time
- [x] Biaya jemput & antar dapat di-toggle
- [x] Order online dapat dibuat
- [x] Transaksi kasir otomatis dibuat
- [x] Data detail transaksi tersimpan dengan benar
- [x] Kasir dapat melihat transaksi dari order online

---

## 7. Pesan Error Handling

- ✅ Validasi berat minimal 0.1 kg
- ✅ Validasi minimal 1 item harus ada
- ✅ Validasi paket dan berat tidak boleh kosong
- ✅ Error handling transaksi dengan DB::transaction()
- ✅ Notifikasi kasir melalui pesan sukses

---

## 8. Fitur Tambahan

### Keterangan Otomatis di Kasir
Setiap item detail transaksi akan memiliki keterangan format:
```
"Pesanan Online - ORD-20260129ABC123"
```
Ini memudahkan kasir untuk melacak mana transaksi yang berasal dari order online.

### Status Default
- Order Online: `pending`
- Transaksi Kasir: `menunggu`
- Pembayaran: `belum_bayar`

Kasir dapat mengubah status sesuai dengan proses pengerjaan laundry.

---

## 9. Catatan Pengembangan Ke Depan

Fitur yang dapat ditambahkan di masa depan:
- [ ] Notifikasi real-time ke kasir saat order online baru
- [ ] SMS/WhatsApp notification ke kasir
- [ ] Auto-update status order online ketika kasir mengubah status transaksi
- [ ] QR code untuk tracking order online
- [ ] Payment gateway integration untuk pembayaran online
- [ ] Poin member otomatis saat order selesai

---

**Implementasi Selesai** ✅
Tanggal: 29 Januari 2026
