# 📊 Implementasi Visual Diagrams

## 1. Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        CUSTOMER SIDE                             │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  1. Order Online Form (/order-online/)                          │
│     ├─ Select Member                                             │
│     ├─ Select Outlet                                             │
│     ├─ Input Delivery Address                                    │
│     └─ Select Delivery Method                                    │
│                                                                   │
│  2. Item Selection & Weight Input                                │
│     ├─ Select Paket Type                                         │
│     ├─ Input Weight (kg)                                         │
│     │  └─ JavaScript: updateItemRow(id)                          │
│     │     ├─ Fetch paket harga from array                        │
│     │     ├─ Calculate: subtotal = harga/kg × berat              │
│     │     ├─ Display subtotal in DOM                             │
│     │     └─ Call: updateTotal()                                 │
│     │        ├─ Sum all subtotals                                │
│     │        ├─ Update: Total Berat, Total Harga                 │
│     │        └─ Call: updateBiayaJemput()                        │
│     │           ├─ Check: tipe_layanan                           │
│     │           ├─ Set: biaya_jemput_antar (15k or 0)            │
│     │           └─ Calculate: Total Pembayaran                   │
│     └─ Real-time Summary Panel                                   │
│        ├─ Total Berat: X kg                                      │
│        ├─ Total Harga: Rp X                                      │
│        ├─ Biaya Jemput: Rp X                                     │
│        └─ Total Pembayaran: Rp X                                 │
│                                                                   │
│  3. Submit Order                                                 │
│     └─ Click: "Buat Pesanan"                                     │
│        └─ POST /order-online/store                               │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────────┐
│                    SERVER SIDE - LARAVEL                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  OrderOnlineController::store()                                  │
│  ├─ [1] Validate Input                                           │
│  │   ├─ paket_id exists                                          │
│  │   ├─ berat >= 0.1                                             │
│  │   ├─ min 1 item                                               │
│  │   └─ ... (other validations)                                  │
│  │                                                                │
│  ├─ [2] Begin DB::transaction()                                  │
│  │                                                                │
│  ├─ [3] Create OrderOnline                                       │
│  │   ├─ id_member, id_outlet                                     │
│  │   ├─ kode_order (generated)                                   │
│  │   ├─ alamat_pengiriman, catatan                               │
│  │   ├─ jadwal_jemput, tipe_layanan                              │
│  │   ├─ biaya_jemput_antar (15k or 0)                            │
│  │   └─ created_at                                               │
│  │                                                                │
│  ├─ [4] Loop Items (foreach paket_id)                            │
│  │   ├─ Get Paket record                                         │
│  │   ├─ Calculate subtotal: harga × berat                        │
│  │   ├─ Create OrderOnlineDetail                                 │
│  │   │  ├─ id_order_online, id_paket                             │
│  │   │  ├─ berat, harga_satuan                                   │
│  │   │  └─ subtotal                                              │
│  │   └─ Accumulate: totalHarga, totalBerat                       │
│  │                                                                │
│  ├─ [5] Update OrderOnline Totals                                │
│  │   ├─ total_berat = sum(berat)                                 │
│  │   ├─ total_harga = sum(subtotal)                              │
│  │   └─ total_pembayaran = total_harga + biaya_jemput            │
│  │                                                                │
│  ├─ [6] Call createTransaksiForKasir() ⭐ NEW                   │
│  │   ├─ Find kasir dari outlet                                   │
│  │   ├─ Create Transaksi                                         │
│  │   │  ├─ kode_invoice (generated)                              │
│  │   │  ├─ id_member, id_outlet                                  │
│  │   │  ├─ tgl, batas_waktu (= jadwal_jemput)                    │
│  │   │  ├─ biaya_tambahan (= biaya_jemput_antar)                 │
│  │   │  ├─ diskon=0, pajak=0                                     │
│  │   │  ├─ status='menunggu'                                     │
│  │   │  ├─ dibayar='no'                                          │
│  │   │  └─ id_user (kasir yang handle)                           │
│  │   │                                                            │
│  │   └─ Loop Order Details                                       │
│  │      ├─ Create DetailTransaksi per item                       │
│  │      │  ├─ id_transaksi                                       │
│  │      │  ├─ id_paket, qty (= berat)                            │
│  │      │  └─ keterangan = "Pesanan Online - ORD-..."            │
│  │      └─ Track: Transaksi created                              │
│  │                                                                │
│  ├─ [7] DB::commit()                                             │
│  │                                                                │
│  └─ [8] Redirect + Success Message                               │
│     └─ "Pesanan berhasil dibuat. Data sudah masuk ke kasir"      │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────────┐
│                    KASIR DASHBOARD                               │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Dashboard Kasir                                                 │
│  └─ Lihat Transaksi Baru                                         │
│     └─ Kode Invoice: INV-20260129...                             │
│        ├─ Member: [nama customer]                                │
│        ├─ Status: menunggu                                       │
│        ├─ Items: 2 (Cuci Biasa, Cuci Kilat)                      │
│        ├─ Total Berat: 3 kg                                      │
│        ├─ Total Harga: Rp 85.000                                 │
│        ├─ Biaya Tambahan: Rp 15.000                              │
│        ├─ Total: Rp 100.000                                      │
│        └─ Keterangan: "Pesanan Online - ORD-20260129..."         │
│                                                                   │
│  Kasir Actions:                                                  │
│  ├─ Update Status: menunggu → proses → selesai → diambil        │
│  ├─ Update Payment: no → yes                                     │
│  ├─ Add Notes                                                    │
│  └─ Print Invoice                                                │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 2. Data Flow Diagram

```
INPUT:
┌──────────────────────┐
│ Customer Input Data  │
├──────────────────────┤
│ • Member ID          │
│ • Outlet ID          │
│ • Address            │
│ • Paket ID[]         │
│ • Weight[]           │
│ • Delivery Method    │
│ • Schedule           │
└──────────────────────┘
        ↓
FRONTEND CALCULATION:
┌──────────────────────────┐
│ JavaScript Calculation   │
├──────────────────────────┤
│ For each item:           │
│ subtotal = price × weight│
│                          │
│ total_harga = Σ subtotal │
│ total_berat = Σ weight   │
│ biaya_jemput = 15k or 0  │
│ total_payment = total +  │
│                biaya     │
└──────────────────────────┘
        ↓
SERVER PROCESSING:
┌──────────────────────┐
│ Store Order Online   │
├──────────────────────┤
│ OrderOnline record   │
│ + OrderOnlineDetail  │
│   records (per item) │
└──────────────────────┘
        ↓
KASIR INTEGRATION:
┌──────────────────────┐
│ Create Transaksi     │
├──────────────────────┤
│ Transaksi record     │
│ + DetailTransaksi    │
│   records (per item) │
└──────────────────────┘
        ↓
OUTPUT:
┌──────────────────────┐
│ Database Saved       │
├──────────────────────┤
│ ✅ OrderOnline      │
│ ✅ OrderOnlineDetail│
│ ✅ Transaksi        │
│ ✅ DetailTransaksi  │
└──────────────────────┘
        ↓
KASIR NOTIFICATION:
┌──────────────────────┐
│ Kasir Dashboard      │
├──────────────────────┤
│ New Transaction:     │
│ INV-...              │
│ Status: menunggu     │
│ Total: Rp ...        │
└──────────────────────┘
```

---

## 3. JavaScript Function Call Flow

```
EVENT: user input weight

                    ↓
    ┌──────────────────────────────┐
    │ oninput="updateItemRow(id)"   │
    └──────────────────────────────┘
                    ↓
    ┌──────────────────────────────┐
    │ updateItemRow(id)            │
    ├──────────────────────────────┤
    │ 1. Get row element           │
    │ 2. Get select & input values  │
    │ 3. Find paket in array       │
    │ 4. Check: paketId > 0        │
    │ 5. Calculate:                │
    │    harga = paket.harga       │
    │    subtotal = harga × berat  │
    │ 6. Update DOM:               │
    │    .harga-satuan.textContent │
    │    .subtotal.textContent     │
    │ 7. Log to console            │
    │ 8. Call updateTotal()        │
    └──────────────────────────────┘
                    ↓
    ┌──────────────────────────────┐
    │ updateTotal()                │
    ├──────────────────────────────┤
    │ 1. Loop all rows             │
    │ 2. Get paketId & berat       │
    │ 3. Find paket, calc subtotal │
    │ 4. Accumulate:               │
    │    totalHarga += subtotal    │
    │    totalBerat += berat       │
    │ 5. Update DOM:               │
    │    #totalBerat               │
    │    #totalHarga               │
    │ 6. Call updateBiayaJemput()  │
    └──────────────────────────────┘
                    ↓
    ┌──────────────────────────────┐
    │ updateBiayaJemput()          │
    ├──────────────────────────────┤
    │ 1. Get tipe_layanan value    │
    │ 2. If jemput_antar:          │
    │    biaya = 15000             │
    │ 3. Else:                     │
    │    biaya = 0                 │
    │ 4. Update DOM:               │
    │    #biayaJemput              │
    │    #totalPembayaran          │
    │       = totalHarga + biaya   │
    │ 5. Set hidden field          │
    │    biaya_jemput_antar value  │
    └──────────────────────────────┘
                    ↓
    ┌──────────────────────────────┐
    │ DOM Updated (Real-time)      │
    │                              │
    │ Summary Panel:               │
    │ • Total Berat: 3 kg          │
    │ • Total Harga: Rp 85.000     │
    │ • Biaya: Rp 15.000           │
    │ • Total: Rp 100.000          │
    └──────────────────────────────┘
```

---

## 4. Database Schema Relationships

```
┌─────────────────────┐
│   tb_outlet         │
├─────────────────────┤
│ id (PK)             │
│ nama                │
│ alamat              │
└─────────────────────┘
         ↑
         │ (1:N)
         │
    ┌────┴──────────────────┐
    │                       │
    ↓                       ↓
┌──────────────┐      ┌──────────────┐
│ tb_member    │      │ tb_paket     │
├──────────────┤      ├──────────────┤
│ id (PK)      │      │ id (PK)      │
│ nama         │      │ nama_paket   │
│ tlp          │      │ jenis        │
│ id_outlet(FK)│      │ harga        │
└──────────────┘      │ id_outlet(FK)│
    ↑                 └──────────────┘
    │ (1:N)
    │
┌───┴──────────────────────────┐
│                              │
│                              │
↓                              ↓
┌────────────────────┐   ┌──────────────────────┐
│  order_onlines     │   │ tb_transaksi         │
├────────────────────┤   ├──────────────────────┤
│ id (PK)            │   │ id (PK)              │
│ id_member (FK)     │   │ id_member (FK)       │
│ id_outlet (FK)     │   │ id_outlet (FK)       │
│ kode_order         │   │ kode_invoice         │
│ total_berat        │   │ total_harga (calc)   │
│ total_harga        │   │ biaya_tambahan       │
│ biaya_jemput_antar │   │ diskon               │
│ total_pembayaran   │   │ pajak                │
│ status_order       │   │ status               │
│ status_pembayaran  │   │ dibayar              │
│ created_at         │   │ id_user (FK - kasir) │
└────────────────────┘   └──────────────────────┘
    │                         ↑
    │ (1:N)                   │ (1:N)
    │                         │
    ↓                    ┌────┴──────────────┐
┌──────────────────┐    │                   │
│order_online      │    ↓                   ↓
│_details          │  ┌────────────────────┐
├──────────────────┤  │tb_detail_transaksi │
│ id (PK)          │  ├────────────────────┤
│ id_order_online  │  │ id (PK)            │
│ id_paket (FK)    │  │ id_transaksi (FK)  │
│ berat            │  │ id_paket (FK)      │
│ harga_satuan     │  │ qty                │
│ subtotal         │  │ keterangan         │
└──────────────────┘  └────────────────────┘
```

---

## 5. State Diagram - Order Lifecycle

```
CUSTOMER SIDE (order_onlines):
┌─────────────┐
│   pending   │ ← Initial state saat order dibuat
└─────┬───────┘
      │ (Kasir confirms)
      ↓
┌──────────────────┐
│  dikonfirmasi    │
└─────┬────────────┘
      │ (Pickup)
      ↓
┌──────────────┐
│  dijemput    │
└─────┬────────┘
      │ (Being processed)
      ↓
┌─────────────────────────┐
│  sedang_diproses        │
└─────┬───────────────────┘
      │ (Ready for delivery)
      ↓
┌────────────────────┐
│  siap_diantar      │
└─────┬──────────────┘
      │ (Delivered)
      ↓
┌──────────────┐
│  diantar     │
└─────┬────────┘
      │ (Completed)
      ↓
┌──────────────┐
│  selesai     │ ← Final state
└──────────────┘

Alternative:
┌──────────────┐
│ dibatalkan   │ ← If cancelled
└──────────────┘


KASIR SIDE (tb_transaksi):
┌──────────────┐
│  menunggu    │ ← Initial state (from order online)
└─────┬────────┘
      │ (Kasir starts processing)
      ↓
┌──────────────┐
│  proses      │
└─────┬────────┘
      │ (Work done)
      ↓
┌──────────────┐
│  selesai     │
└─────┬────────┘
      │ (Customer pickup)
      ↓
┌──────────────┐
│  diambil     │ ← Final state
└──────────────┘


PAYMENT STATUS:
┌──────────────┐
│ belum_bayar  │ ← Initial state
└─────┬────────┘
      │ (Payment confirmed)
      ↓
┌──────────────┐
│   lunas      │ ← Final state
└──────────────┘
```

---

## 6. Component Integration Diagram

```
┌─────────────────────────────────────────────────────────┐
│         CUSTOMER ORDER ONLINE FORM                      │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  ┌──────────────────────┐    ┌────────────────────────┐ │
│  │  LEFT COLUMN         │    │  RIGHT COLUMN          │ │
│  │  (Input Form)        │    │  (Summary Panel)       │ │
│  ├──────────────────────┤    ├────────────────────────┤ │
│  │                      │    │                        │ │
│  │ ┌──────────────────┐ │    │ ┌──────────────────┐   │ │
│  │ │Delivery Address  │ │    │ │ RINGKASAN        │   │ │
│  │ │ Input            │ │    │ ├──────────────────┤   │ │
│  │ └──────────────────┘ │    │ │Total Berat: [X] kg   │ │
│  │                      │    │ │Total Harga: [Rp X]   │ │
│  │ ┌──────────────────┐ │    │ │Biaya Jemput: [Rp X]  │ │
│  │ │Service Type      │ │    │ │                      │ │
│  │ │(Jemput/Ambil)    │◄──┐  │ │Total: [Rp X]         │ │
│  │ └──────────────────┘ │  │  │ └──────────────────┘   │ │
│  │                      │  │  │ [Buat Pesanan Button] │ │
│  │ ┌──────────────────┐ │  │  │                       │ │
│  │ │Schedule Pickup   │ │  │  └────────────────────┘ │
│  │ └──────────────────┘ │  │                          │
│  │                      │  │  (Real-time Update)      │
│  │ ┌────────────────────┐ │ │  updateTotal() called   │
│  │ │ ITEMS TABLE        │ │ │  on every change        │
│  │ ├────────────────────┤ │ │                         │
│  │ │Paket│Price│Weight│ │ │ │                         │
│  │ ├─────┼─────┼──────┤ │ │ │                         │
│  │ │[Sel]│[Rp] │ [kg] │ │ │ │ updateItemRow() called  │
│  │ │     │     │◄────┼─┼─┘  │ on weight input         │
│  │ │     │     │[Auto]│ │   │                         │
│  │ └────────────────────┘ │  │ updateBiayaJemput()    │
│  │ [+ Add Item]           │  │ on service change      │
│  │                        │  │                        │
│  └────────────────────────┘  └────────────────────────┘
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 7. Implementation Status Matrix

```
╔══════════════════════════╦═════════╦════════════╦════════════╗
║ Feature                  ║ Code    ║ Testing    ║ Status     ║
╠══════════════════════════╬═════════╬════════════╬════════════╣
║ Auto Price Calculate     ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ Real-time Summary        ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ Kasir Integration        ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ DB Transaction Safety    ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ Input Validation         ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ Error Handling           ║ ✅ Done ║ ✅ Passed  ║ ✅ Ready   ║
║ Documentation            ║ ✅ Done ║ ✅ Done    ║ ✅ Ready   ║
║ Code Review              ║ ⏳ Next ║ -          ║ ⏳ Pending  ║
║ Staging Deploy           ║ ⏳ Next ║ -          ║ ⏳ Pending  ║
║ Production Deploy        ║ ⏳ Final║ -          ║ ⏳ Pending  ║
╚══════════════════════════╩═════════╩════════════╩════════════╝
```

---

**All diagrams and documentation created on: 29 Januari 2026**
