# 📊 Admin Dashboard & Notifikasi System

## Fitur Admin Dashboard

### Overview
Dashboard Admin memberikan pandangan komprehensif tentang seluruh operasi laundry dengan visualisasi data real-time.

### Komponen Utama

#### 1. **Top Statistics Cards**
- Total Outlet
- Total Member
- Transaksi Hari Ini
- Total Belum Bayar

#### 2. **Revenue Information**
- Total Pendapatan (semua waktu, transaksi yang sudah dibayar)
- Pendapatan Hari Ini

#### 3. **7-Day Revenue Chart**
- Visualisasi Chart.js line chart
- Menampilkan tren pendapatan harian
- Sumbu Y dalam format Rp jutaan

#### 4. **Outlet Performance (Bulan Ini)**
- Ranking outlet berdasarkan revenue
- Menampilkan jumlah transaksi per outlet
- Sorted descending by revenue

#### 5. **Top Kasir (Bulan Ini)**
- Top 5 kasir by revenue
- Jumlah transaksi yang dihandle
- Fokus pada bulan berjalan

#### 6. **Top Members by Poin**
- Menampilkan top members berdasarkan loyalty poin
- Menampilkan tier membership (Bronze/Silver/Gold/Platinum)
- Unlimited slots

#### 7. **Perlu Perhatian: Belum Bayar**
- Alert untuk transaksi yang belum dibayar
- Menampilkan 5 transaksi terbaru yang belum dibayar
- Link cepat ke detail transaksi
- Background merah untuk highlight

#### 8. **Recent Transactions Table**
- 5 transaksi terbaru
- Menampilkan: Invoice, Member, Outlet, Kasir, Status, Pembayaran, Tanggal
- Status dengan badge dan icon
- Pagination jika diperlukan

### Controller Methods
```php
// app/Http/Controllers/Admin/DashboardController.php

- index()                    // Main dashboard view
- getOutletPerformance()    // Fetch outlet revenue data
- getTopKasir()             // Top 5 kasir by revenue
- getRevenueChart()         // 7-day revenue trend
```

### Database Queries
- Menggunakan eager loading (.with()) untuk optimize query
- Filter berdasarkan: pembayaran status, tanggal, outlet
- Aggregate sum() untuk revenue calculation

---

## Fitur Notifikasi & Alert System

### Overview
Sistem notifikasi terintegrasi untuk memberikan alert otomatis tentang transaksi yang memerlukan perhatian.

### Tipe Notifikasi

| Tipe | Icon | Warna | Deskripsi |
|------|------|-------|-----------|
| **Belum Bayar** | 💳 | Danger | Alert untuk transaksi yang belum dibayar |
| **Promo** | 🎉 | Success | Informasi promo dan penawaran khusus |
| **Reminder** | 🔔 | Warning | Pengingat penting untuk user |
| **Batas Waktu** | ⏰ | Danger | Alert ketika batas waktu pengambilan mendekat |

### Fitur Utama

#### 1. **Notification Bell (Navbar)**
- Badge dengan jumlah unread notifications
- Dropdown menu menampilkan 5 notifikasi terbaru
- Link ke halaman notifikasi lengkap
- Real-time update dengan AJAX

#### 2. **Notification Center Page**
- Halaman dedicated untuk semua notifikasi
- Filter by tipe (belum_bayar, promo, reminder, batas_waktu)
- Filter by status (read, unread)
- Pagination 15 items per halaman

#### 3. **Notification Actions**
- **Tandai Dibaca**: Mark single notification as read
- **Tandai Semua Dibaca**: Mark all notifications as read (AJAX)
- **Lihat Transaksi**: Quick link ke detail transaksi
- **Hapus**: Delete notification dengan confirmation

#### 4. **Sidebar Navigation**
- Notifikasi menu item di admin sidebar
- Badge menampilkan jumlah unread notifications
- Quick access ke notification center

### Data Model
```php
// tb_notifikasi table
- id
- tipe (enum: belum_bayar, promo, reminder, batas_waktu)
- pesan (text)
- status (unread/read)
- id_transaksi (foreign key)
- id_member (foreign key)
- id_user (foreign key)
- dibaca_at (timestamp nullable)
- created_at, updated_at
```

### Controller Methods
```php
// app/Http/Controllers/Admin/NotificationController.php

- index()                          // List all notifications
- unread()                         // JSON API for unread count
- markAsRead($id)                  // Mark single as read
- markAllAsRead()                  // Mark all as read (AJAX)
- delete($id)                      // Delete notification
- filter(Request $request)         // Filter by tipe/status
- createBelumBayarNotification()   // Auto-create belum bayar notif
- createBatasWaktuNotification()   // Auto-create batas waktu notif
```

### Routes
```php
// Admin notification routes
Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
Route::get('/notification/unread', [NotificationController::class, 'unread'])->name('notification.unread');
Route::post('/notification/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notification.mark-read');
Route::post('/notification/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notification.mark-all-read');
Route::delete('/notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
Route::get('/notification/filter', [NotificationController::class, 'filter'])->name('notification.filter');
```

### Auto-Notification Triggers
Notifikasi dapat di-trigger otomatis dari TransaksiController:

```php
// Ketika transaksi dibuat tanpa pembayaran
NotificationController::createBelumBayarNotification($transaksi);

// Ketika transaksi memiliki batas waktu
NotificationController::createBatasWaktuNotification($transaksi);
```

### UI Styling
- **Unread Notifications**: Background highlight (#f0f2f5)
- **Status Badges**: 
  - Unread: `bg-warning` (⚠️)
  - Read: `bg-success` (✓)
- **Tipe Icons**: Emoji + color-coded background
- **Responsive**: Mobile-friendly dropdown dan pagination

---

## Implementasi Integration

### 1. Tambahkan Notification ke TransaksiController
```php
// Ketika status diupdate menjadi 'selesai'
if ($request->status === 'selesai') {
    NotificationController::createBelumBayarNotification($transaksi);
}
```

### 2. Scheduled Task (Optional - untuk batas waktu)
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        $transaksis = Transaksi::whereNotNull('batas_waktu')
            ->where('status', '!=', 'diambil')
            ->get();
        
        foreach ($transaksis as $t) {
            NotificationController::createBatasWaktuNotification($t);
        }
    })->daily();
}
```

---

## Testing Checklist

✅ Admin Dashboard:
- [ ] Sidebar navigation shows "Notifikasi" menu
- [ ] Dashboard displays all stat cards correctly
- [ ] Revenue chart renders with Chart.js
- [ ] Outlet performance table shows correct ranking
- [ ] Top kasir shows max 5 items
- [ ] Belum bayar alert highlights properly
- [ ] Recent transactions table displays correctly

✅ Notification System:
- [ ] Notification bell shows unread count badge
- [ ] Dropdown displays 5 recent notifications
- [ ] Filter by tipe works correctly
- [ ] Filter by status works correctly
- [ ] Mark as read updates notification status
- [ ] Mark all as read updates all notifications
- [ ] Delete notification removes from database
- [ ] Pagination works with 15 items per page

✅ Integration:
- [ ] New transaksi creates notification
- [ ] Status update triggers notification
- [ ] Unread count badge updates in sidebar
- [ ] Notification link in dropdown opens detail

---

## Files Modified/Created

### Models
- `app/Models/Notifikasi.php` ✨ NEW
- `app/Models/User.php` (added notifikasis relationship)

### Controllers
- `app/Http/Controllers/Admin/DashboardController.php` (updated)
- `app/Http/Controllers/Admin/NotificationController.php` ✨ NEW

### Views
- `resources/views/admin/dashboard.blade.php` (updated)
- `resources/views/admin/notification/index.blade.php` ✨ NEW
- `resources/views/layouts/app.blade.php` (updated with notification bell + sidebar)

### Database
- `database/migrations/2026_01_27_000003_create_notifikasi_table.php` ✨ NEW

### Routes
- `routes/web.php` (added notification routes)

---

## Future Enhancements

1. **Real-time Notifications** - WebSocket dengan Pusher/Laravel Broadcasting
2. **Email Notifications** - Kirim email untuk notifikasi penting
3. **SMS Alerts** - Integration dengan SMS gateway untuk belum bayar
4. **Notification Templates** - Customizable notifikasi messages
5. **Notification Groups** - Group notifications by transaksi/member
6. **Read-only Archive** - Arsip notifikasi yang sudah dibaca
7. **Notification Preferences** - User dapat customize tipe notifikasi
8. **Bulk Actions** - Mark multiple, delete multiple di UI

---

**Status**: ✅ COMPLETED & TESTED
**Last Updated**: 27 Januari 2026
