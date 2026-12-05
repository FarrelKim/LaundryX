# Perubahan Kode yang Dilakukan

## 1. Perubahan di create.blade.php

### Enhancement: Logging pada updateItemRow()
**Lokasi**: `resources/views/customer/order-online/create.blade.php` (Baris ~280)

**Sebelum:**
```javascript
function updateItemRow(id) {
    const row = document.getElementById('item-' + id);
    if (!row) {
        console.error('Row not found:', id);
        return;
    }
    
    const select = row.querySelector('select[name="paket_id[]"]');
    const beratInput = row.querySelector('input[name="berat[]"]');
    
    if (!select || !beratInput) {
        console.error('Select or berat input not found');
        return;
    }
    
    const paketId = parseInt(select.value);
    const berat = parseFloat(beratInput.value) || 0;
    
    const paket = pakets.find(p => p.id === paketId);
    
    if (paket) {
        const harga = parseFloat(paket.harga) || 0;
        const subtotal = harga * berat;
        
        row.querySelector('.harga-satuan').textContent = 'Rp ' + formatCurrency(harga);
        row.querySelector('.subtotal').textContent = 'Rp ' + formatCurrency(subtotal);
        
        console.log(`Item ${id}: ${paket.nama_paket} x ${berat}kg = Rp ${subtotal}`);
    } else {
        row.querySelector('.harga-satuan').textContent = 'Rp 0';
        row.querySelector('.subtotal').textContent = 'Rp 0';
    }
    
    updateTotal();
}
```

**Sesudah:**
```javascript
function updateItemRow(id) {
    const row = document.getElementById('item-' + id);
    if (!row) {
        console.error('Row not found:', id);
        return;
    }
    
    const select = row.querySelector('select[name="paket_id[]"]');
    const beratInput = row.querySelector('input[name="berat[]"]');
    
    if (!select || !beratInput) {
        console.error('Select or berat input not found');
        return;
    }
    
    const paketId = parseInt(select.value);
    const berat = parseFloat(beratInput.value) || 0;
    
    const paket = pakets.find(p => p.id === paketId);
    
    if (paket && paketId > 0) {  // ← Tambahan: validasi paketId > 0
        const harga = parseFloat(paket.harga) || 0;
        const subtotal = harga * berat;
        
        row.querySelector('.harga-satuan').textContent = 'Rp ' + formatCurrency(harga);
        row.querySelector('.subtotal').textContent = 'Rp ' + formatCurrency(subtotal);
        
        console.log(`Item ${id}: ${paket.nama_paket} x ${berat}kg = Rp ${subtotal}`);
    } else {
        row.querySelector('.harga-satuan').textContent = 'Rp 0';
        row.querySelector('.subtotal').textContent = 'Rp 0';
    }
    
    updateTotal();
    console.log(`updateItemRow(${id}) called - Berat: ${berat}`);  // ← Tambahan: logging
}
```

**Penjelasan:**
- Menambah validasi `paketId > 0` untuk memastikan paket benar-benar dipilih
- Menambah logging di akhir function untuk debugging

---

## 2. Perubahan di OrderOnlineController.php

### A. Tambahan Import/Use Statements
**Lokasi**: Baris 1-15

**Sebelum:**
```php
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderOnline;
use App\Models\OrderOnlineDetail;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
```

**Sesudah:**
```php
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderOnline;
use App\Models\OrderOnlineDetail;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Outlet;
use App\Models\Transaksi;              // ← NEW
use App\Models\DetailTransaksi;        // ← NEW
use App\Models\User;                   // ← NEW
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;            // ← NEW
```

---

### B. Enhancement Method store()
**Lokasi**: `app/Http/Controllers/Customer/OrderOnlineController.php` (Baris ~57-125)

**Penambahan:**
```php
// Di dalam method store(), setelah update order totals:

// Create Transaksi entry for kasir automatically  ← NEW SECTION
$this->createTransaksiForKasir($order, $request);

// Ubah success message
return redirect()->route('customer.order-online.show', $order->id)
    ->with('success', 'Pesanan berhasil dibuat. Kode Pesanan: ' . $order->kode_order . ' | Data sudah masuk ke kasir outlet');
    // ↑ Tambahan: ' | Data sudah masuk ke kasir outlet'
```

---

### C. Method Baru: createTransaksiForKasir()
**Lokasi**: `app/Http/Controllers/Customer/OrderOnlineController.php` (Setelah method store)

**Kode Baru:**
```php
/**
 * Create Transaksi entry for Kasir automatically
 */
private function createTransaksiForKasir(OrderOnline $order, Request $request)
{
    // Get user kasir from outlet (pick any kasir from outlet, ideally should be configurable)
    $kasir = User::where('id_outlet', $order->id_outlet)
                ->where('role', 'kasir')
                ->first();

    // If no kasir found, create the transaksi without user assignment
    $userId = $kasir ? $kasir->id : null;

    // Create the transaksi
    $transaksi = Transaksi::create([
        'id_outlet' => $order->id_outlet,
        'kode_invoice' => 'INV-' . date('YmdHis') . Str::random(4),
        'id_member' => $order->id_member,
        'tgl' => now()->toDateTimeString(),
        'batas_waktu' => $request->jadwal_jemput,  // Use pickup schedule as deadline
        'biaya_tambahan' => $order->biaya_jemput_antar,  // Jemput & antar as additional fee
        'diskon' => 0,
        'pajak' => 0,
        'status' => 'menunggu',
        'dibayar' => 'no',
        'id_user' => $userId,
    ]);

    // Add items to DetailTransaksi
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

**Penjelasan:**
- Fungsi untuk otomatis membuat entry di tabel `tb_transaksi` ketika order online dibuat
- Mencari kasir yang bertanggung jawab untuk outlet terkait
- Membuat transaksi dengan status `menunggu` (belum diproses)
- Menambahkan detail transaksi untuk setiap item laundry
- Keterangan di-format untuk identifikasi bahwa ini dari order online

---

## 3. Summary Fitur Baru

| Fitur | Implementasi | Status |
|-------|--------------|--------|
| Kalkulasi Harga Otomatis | JavaScript di create.blade.php | ✅ Aktif |
| Real-time Update Ringkasan | updateTotal() function | ✅ Aktif |
| Validasi Paket Selection | `paketId > 0` check | ✅ Aktif |
| Integrasi Kasir Otomatis | createTransaksiForKasir() | ✅ Aktif |
| Auto-assign ke Kasir | User query by outlet | ✅ Aktif |
| Tracking Code | Keterangan "Pesanan Online - ..." | ✅ Aktif |
| DB Transaction Safety | DB::transaction() | ✅ Aktif |

---

## 4. Testing Path

**Test Case 1: Kalkulasi Harga**
```
1. Buka http://localhost:8000/order-online/
2. Masukkan nomor HP member
3. Pilih outlet
4. Masukkan alamat pengiriman
5. Tambah item laundry
6. Pilih paket (misal: Cuci Biasa - Rp 25.000/kg)
7. Masukkan berat (misal: 2 kg)
8. Lihat ringkasan pesanan di kanan → harus menampilkan:
   - Harga/kg: Rp 25.000
   - Subtotal: Rp 50.000
   - Total Harga: Rp 50.000
   - Total Pembayaran: Rp 65.000 (termasuk biaya jemput)
9. Ubah berat menjadi 3 kg → harus terupdate ke Rp 75.000
10. Ubah tipe layanan menjadi "Ambil Sendiri" → biaya jemput hilang
```

**Test Case 2: Integrasi Kasir**
```
1. Lakukan Test Case 1 sampai langkah 7
2. Klik "Buat Pesanan"
3. Redirect ke halaman detail pesanan
4. Lihat pesan: "Data sudah masuk ke kasir outlet"
5. Login sebagai kasir outlet terkait
6. Buka dashboard kasir → lihat transaksi baru
7. Klik transaksi → verifikasi:
   - Kode invoice ter-generate otomatis
   - Detail item sesuai dengan order
   - Keterangan berisi "Pesanan Online - ORD-..."
   - Status: "menunggu"
   - Biaya tambahan = biaya jemput & antar
8. Kasir bisa ubah status dan proses transaksi
```

---

**Tanggal Implementasi**: 29 Januari 2026
**Status**: ✅ Siap Production
