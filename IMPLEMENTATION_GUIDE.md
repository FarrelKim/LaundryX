# 🎯 Panduan Implementasi Lengkap - Sistem Laundry Management

## 📋 Daftar Isi
1. [Instalasi & Setup](#instalasi--setup)
2. [Fitur-Fitur Implemented](#fitur-fitur-implemented)
3. [Database Schema](#database-schema)
4. [API Routes](#api-routes)
5. [User Guide](#user-guide)
6. [Development Guide](#development-guide)
7. [Troubleshooting](#troubleshooting)

---

## 🔧 Instalasi & Setup

### Prerequisites
- PHP 8.2+
- MySQL 5.7+
- Composer
- Node.js (optional, untuk dev)

### Installation Steps

```bash
# 1. Clone/Extract project
cd d:\laragon\www\ProjUPKDeni_PengelolaLaundry

# 2. Install dependencies
composer install

# 3. Copy .env file
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Configure database di .env
DB_DATABASE=pengelolaan_laundry
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations
php artisan migrate

# 7. Create symlink (jika perlu)
php artisan storage:link

# 8. Start development server
php artisan serve
```

### Initial User Credentials
- Username: `admin`
- Password: `123456`

---

## ✨ Fitur-Fitur Implemented

### 1️⃣ Dashboard Owner dengan Grafik

**URL**: `/owner/dashboard`

**Akses**: Owner role

**Komponen**:
- **Pendapatan 12 Bulan Terakhir** (Line Chart)
  - Menampilkan tren revenue tahunan
  - Warna hijau (#2dce89)
  - Format currency Rp juta

- **Transaksi 7 Hari Terakhir** (Bar Chart)
  - Jumlah transaksi per hari
  - Warna biru (#5e72e4)
  - Grouped by day

- **Top 5 Outlet by Revenue** (Bar Chart)
  - Ranking outlet berdasarkan revenue
  - Horizontal bar chart
  - Nama outlet di sumbu Y

**Code Location**:
```
app/Http/Controllers/Owner/DashboardController.php
resources/views/owner/dashboard.blade.php
```

---

### 2️⃣ Print Struk Transaksi

**URL**: `/kasir/transaksi/{id}/print`

**Akses**: Kasir role

**Fitur**:
- Thermal printer optimized (80mm width)
- Full transaction details
- Item breakdown dengan harga satuan x qty
- Total & pajak calculation
- Optimized untuk print langsung ke printer

**Print Format**:
```
╔════════════════════════════════════════╗
║      KWITANSI TRANSAKSI LAUNDRY       ║
║                                        ║
║ No. Invoice: INV-001-2026-0001         ║
║ Tanggal: 27/01/2026 10:30              ║
║ Member: Ahmad Sudarsono                ║
║ ────────────────────────────────────── ║
║ Paket  │  Qty  │ Harga  │ Subtotal    ║
║ Cuci Kering │ 5kg │ Rp25.000 │ Rp125.000 ║
║ Setrika  │ 3kg │ Rp15.000 │ Rp45.000  ║
║ ────────────────────────────────────── ║
║ Total Harga: Rp170.000                 ║
║ Pajak (10%): Rp17.000                  ║
║ TOTAL BAYAR: Rp187.000                 ║
║                                        ║
║ Batas Waktu: 29/01/2026                ║
║ Terima Kasih!                          ║
╚════════════════════════════════════════╝
```

**Code Location**:
```
app/Http/Controllers/Kasir/TransaksiController.php → print()
resources/views/kasir/transaksi/print.blade.php
```

---

### 3️⃣ Status Transaksi Bertingkat (5 Level)

**URL**: `/kasir/transaksi/{id}`

**Status Progression**:
```
⏳ Menunggu
   ↓
📋 Dalam Antrian
   ↓
🔄 Sedang Diproses
   ↓
✅ Siap Ambil
   ↓
🎉 Diambil (Final)
```

**Features**:
- Visual timeline dengan progress bar
- Button untuk setiap status next valid
- Prevent invalid transitions
- Auto poin reward ketika status = "diambil"

**Poin System**:
```php
Base Poin = Total Transaksi / 1000 (rounded)
Final Poin = Base Poin × Tier Multiplier

// Contoh:
Total = Rp 125,000
Base = 125,000 / 1000 = 125 poin

Jika Bronze (1x): 125 poin
Jika Silver (1.25x): 156 poin
Jika Gold (1.5x): 187 poin
Jika Platinum (2.5x): 312 poin
```

**Code Location**:
```
app/Http/Controllers/Kasir/TransaksiController.php → updateStatus()
app/Models/Transaksi.php → getStatusInfo(), getAvailableNextStatuses()
resources/views/kasir/transaksi/partials/status-timeline.blade.php
database/migrations/2026_01_27_000001_update_transaksi_status_enum_v2.php
```

---

### 4️⃣ Laporan & Export (Excel + PDF)

**URL**: `/kasir/laporan`

**Features**:
- **Filter Options**:
  - Tanggal dari - Tanggal sampai
  - Status transaksi
  - Pembayaran (lunas/belum)
  - Member (autocomplete)

- **Export Excel**:
  - Format .xlsx dengan styling
  - Header berwarna
  - Data dengan border & alignment
  - Summary sheet
  - Kompatibel dengan Excel/Google Sheets

- **Export PDF**:
  - A4 landscape orientation
  - Responsive table
  - Header & footer
  - Page break otomatis
  - Print-ready quality

- **Summary Cards**:
  - Total Transaksi
  - Total Omzet
  - Total Terbayar
  - Total Belum Bayar

**Export Excel Columns**:
```
No | Invoice | Member | Outlet | Kasir | Status | Dibayar | Tanggal | Total
```

**Code Location**:
```
app/Http/Controllers/Kasir/LaporanController.php
app/Exports/TransaksiExport.php
resources/views/kasir/laporan/index.blade.php
resources/views/kasir/laporan/pdf.blade.php
```

**Packages Required**:
- `maatwebsite/excel` v3.1
- `barryvdh/laravel-dompdf`

---

### 5️⃣ Member Loyalty Program

**URL**: `/admin/member/{id}/loyalty`

**Tier System**:

| Tier | Icon | Poin Min | Poin Max | Diskon | Multiplier |
|------|------|----------|----------|--------|-----------|
| Bronze | 🥉 | 0 | 999 | 0% | 1x |
| Silver | 🥈 | 1000 | 4999 | 5% | 1.25x |
| Gold | 🥇 | 5000 | 9999 | 10% | 1.5x |
| Platinum | 💎 | 10000+ | ∞ | 15% | 2.5x |

**Features**:
- Auto tier-up ketika mencapai threshold
- Poin earned setiap transaksi selesai
- Poin history tracking
- Discount otomatis apply

**Poin Calculation**:
```php
// Ketika status transaksi = 'diambil'
base_poin = round(total_transaksi / 1000)
member_poin += base_poin * tier_multiplier
member.poin = total_poin
// Update tier jika applicable
member.tier = calculateNewTier(member.poin)
// Log poin history
```

**Example - Member Progression**:
```
Member: Ahmad Sudarsono

Transaksi 1: Rp 125,000 → 125 poin base
  Tier: Bronze (1x) → 125 poin earned
  Total: 125 poin

Transaksi 2: Rp 250,000 → 250 poin base
  Tier: Bronze (1x) → 250 poin earned
  Total: 375 poin

Transaksi 3: Rp 800,000 → 800 poin base
  Tier: Bronze (1x) → 800 poin earned
  Total: 1,175 poin
  AUTO TIER UP → Silver! 🥈
  
Transaksi 4: Rp 300,000 → 300 poin base
  Tier: Silver (1.25x) → 375 poin earned
  Total: 1,550 poin

Transaksi 5: Rp 500,000 → 500 poin base
  Tier: Silver (1.25x) → 625 poin earned
  Total: 2,175 poin
```

**Code Location**:
```
app/Models/Member.php → loyalty methods
app/Models/PoinHistory.php
app/Http/Controllers/Kasir/TransaksiController.php
resources/views/admin/member/loyalty.blade.php
database/migrations/2026_01_27_000002_add_loyalty_to_member.php
```

---

### 6️⃣ Admin Dashboard Analytics

**URL**: `/admin/dashboard`

**Akses**: Admin role

**Sections**:

1. **Top Statistics** (4 Cards)
   - Total Outlet
   - Total Member
   - Transaksi Hari Ini
   - Total Belum Bayar (Rp)

2. **Revenue Summary** (2 Cards)
   - Total Pendapatan (All-time)
   - Pendapatan Hari Ini

3. **7-Day Revenue Chart**
   - Line chart dengan gridline
   - Y-axis: Rp juta
   - X-axis: Hari (Sun-Sat)

4. **Outlet Performance** (Bulan Ini)
   - Revenue per outlet
   - Transaksi count
   - Sorted by revenue DESC

5. **Top 5 Kasir** (Bulan Ini)
   - Kasir name
   - Revenue generated
   - Transaksi handled

6. **Top Members by Poin**
   - Member name
   - Loyalty tier
   - Poin balance

7. **Alert: Belum Bayar** (Top 5)
   - Invoice number
   - Member name
   - Tanggal transaksi
   - Badge: "Belum Bayar"

8. **Recent Transactions** (5 items)
   - Full transaction table
   - Invoice, Member, Outlet, Kasir
   - Status, Pembayaran, Tanggal

**Code Location**:
```
app/Http/Controllers/Admin/DashboardController.php
resources/views/admin/dashboard.blade.php
```

---

### 7️⃣ Notifikasi & Alert System

**Main Navbar URL**: Notification Bell icon

**Center Page URL**: `/admin/notification`

**Notification Types**:

| Tipe | Icon | Warna | Trigger |
|------|------|-------|---------|
| Belum Bayar | 💳 | Danger | Status = selesai tanpa dibayar |
| Promo | 🎉 | Success | Manual creation |
| Reminder | 🔔 | Warning | Manual creation |
| Batas Waktu | ⏰ | Danger | Transaksi memiliki deadline |

**Features**:

✅ **Notification Bell**
- Unread count badge
- Dropdown dengan 5 recent notifications
- Quick view & actions
- Real-time update

✅ **Notification Center**
- Full notification list
- Filter by tipe
- Filter by status (read/unread)
- Pagination 15/page
- Actions: Mark read, Delete, View transaction

✅ **Sidebar Integration**
- Notifikasi menu item
- Unread count badge
- Quick access

**Notification Status Flow**:
```
1. Created (status = 'unread')
   ↓
2. User views notification
   ↓
3. Marked as read (status = 'read', dibaca_at = now())
   ↓
4. Optional: User deletes
```

**API Endpoints**:
```
GET    /admin/notification                    # List all
GET    /admin/notification/unread             # Get unread count (JSON)
POST   /admin/notification/{id}/mark-read     # Mark single as read
POST   /admin/notification/mark-all-read      # Mark all as read
DELETE /admin/notification/{id}               # Delete notification
GET    /admin/notification/filter?tipe=...&status=... # Filter
```

**Code Location**:
```
app/Models/Notifikasi.php
app/Http/Controllers/Admin/NotificationController.php
resources/views/admin/notification/index.blade.php
database/migrations/2026_01_27_000003_create_notifikasi_table.php
routes/web.php
resources/views/layouts/app.blade.php
```

---

## 📊 Database Schema

### Tables Overview

#### tb_notifikasi
```sql
CREATE TABLE tb_notifikasi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tipe VARCHAR(50),              -- belum_bayar, promo, reminder, batas_waktu
    pesan TEXT,
    status VARCHAR(20) DEFAULT 'unread',  -- unread, read
    id_transaksi BIGINT NULLABLE,
    id_member BIGINT NULLABLE,
    id_user BIGINT NULLABLE,
    dibaca_at TIMESTAMP NULLABLE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (id_transaksi) REFERENCES tb_transaksi(id),
    FOREIGN KEY (id_member) REFERENCES tb_member(id),
    FOREIGN KEY (id_user) REFERENCES tb_user(id),
    
    INDEX (status),
    INDEX (tipe)
);
```

#### tb_poin_history
```sql
CREATE TABLE tb_poin_history (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_member BIGINT,
    tipe VARCHAR(50),              -- earned, redeemed, refund
    poin INT,
    keterangan VARCHAR(255),
    id_transaksi BIGINT NULLABLE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (id_member) REFERENCES tb_member(id),
    FOREIGN KEY (id_transaksi) REFERENCES tb_transaksi(id)
);
```

#### tb_member (updated)
```sql
ALTER TABLE tb_member ADD (
    poin INT DEFAULT 0,
    tier VARCHAR(20) DEFAULT 'bronze'  -- bronze, silver, gold, platinum
);
```

#### tb_transaksi (updated)
```sql
ALTER TABLE tb_transaksi MODIFY status ENUM(
    'menunggu',
    'dalam_antrian',
    'sedang_diproses',
    'siap_ambil',
    'diambil'
) DEFAULT 'menunggu';
```

---

## 🛣️ API Routes

### Authentication Routes
```
GET    /login                      # Show login form
POST   /login                      # Process login
POST   /logout                     # Logout
```

### Admin Routes
```
GET    /admin/dashboard            # Admin dashboard
GET    /admin/notification         # Notification list
GET    /admin/notification/unread  # Unread count (JSON)
POST   /admin/notification/{id}/mark-read
POST   /admin/notification/mark-all-read
DELETE /admin/notification/{id}
GET    /admin/outlet               # List outlets
GET    /admin/member               # List members
GET    /admin/member/{id}/loyalty  # Member loyalty detail
GET    /admin/paket                # List pakets
GET    /admin/user                 # List users
```

### Kasir Routes
```
GET    /kasir/dashboard            # Kasir dashboard
GET    /kasir/transaksi            # List transaksi
GET    /kasir/transaksi/{id}       # Show transaksi detail
POST   /kasir/transaksi            # Create transaksi
POST   /kasir/transaksi/{id}       # Update transaksi
DELETE /kasir/transaksi/{id}       # Delete transaksi
GET    /kasir/transaksi/{id}/print # Print struk
POST   /kasir/transaksi/{id}/update-status  # Update status
GET    /kasir/laporan              # Report page
GET    /kasir/laporan/export-excel # Export to Excel
GET    /kasir/laporan/export-pdf   # Export to PDF
```

### Owner Routes
```
GET    /owner/dashboard            # Owner dashboard with charts
```

---

## 👥 User Guide

### Untuk Kasir

#### Creating Transaction
1. Klik "Transaksi Baru"
2. Pilih member
3. Pilih outlet
4. Tambahkan paket items
5. Masukkan quantity & harga
6. Tentukan batas waktu pengambilan
7. Submit

#### Updating Status
1. Buka transaksi detail
2. Lihat timeline status
3. Klik button status berikutnya
4. Konfirmasi perubahan
5. Sistem otomatis berikan poin

#### Printing Receipt
1. Buka transaksi yang sudah final
2. Klik "Print" atau Print icon
3. Browser print dialog akan muncul
4. Pilih printer thermal (80mm)
5. Print!

#### Creating Report
1. Klik "Laporan" di sidebar
2. Masukkan filter criteria
3. Review summary cards
4. Klik "Export Excel" atau "Export PDF"
5. File akan didownload

### Untuk Admin

#### Viewing Dashboard
1. Akses /admin/dashboard
2. Lihat overview statistics
3. Monitor outlet & kasir performance
4. Check recent transactions
5. View unpaid alerts

#### Managing Notifications
1. Klik notification bell di navbar
2. Lihat recent notifications
3. Buka notifikasi center untuk full list
4. Filter by tipe atau status
5. Mark as read atau delete

#### Managing Members
1. Klik "Member" di sidebar
2. Lihat member list
3. Klik member untuk detail
4. Buka tab "Loyalty" untuk poin history
5. Lihat tier progress

### Untuk Owner

#### Viewing Charts
1. Akses /owner/dashboard
2. Lihat 3 chart utama:
   - 12-month revenue trend
   - 7-day transactions
   - Top 5 outlets
3. Hover chart untuk detail
4. Print dashboard untuk hardcopy

---

## 🛠️ Development Guide

### Adding New Notification Type

```php
// 1. Update Notifikasi model
public function getTipeInfo() {
    $info = [
        'new_type' => [
            'label' => 'Label Baru',
            'icon' => '🆕',
            'color' => 'primary',
        ],
        // ...
    ];
}

// 2. Create notification
Notifikasi::create([
    'tipe' => 'new_type',
    'pesan' => 'Notification message',
    'status' => 'unread',
    'id_transaksi' => $transaksi->id,
    'id_user' => $user->id,
]);
```

### Adding New Status

```php
// 1. Update migration
Schema::table('tb_transaksi', function (Blueprint $table) {
    $table->enum('status', [
        'menunggu',
        'dalam_antrian',
        'sedang_diproses',
        'siap_ambil',
        'diambil',
        'new_status'  // Add here
    ])->default('menunggu');
});

// 2. Update Transaksi model
public function getStatusInfo() {
    return [
        'new_status' => [
            'label' => 'New Status',
            'icon' => '🆕',
            'color' => 'primary',
            'description' => 'Status description'
        ],
        // ...
    ];
}
```

### Querying Notifications

```php
// Get unread notifications for user
$unread = auth()->user()->notifikasis()->unread()->get();

// Get specific type
$belumBayar = auth()->user()->notifikasis()
    ->byTipe('belum_bayar')
    ->get();

// Mark all as read
auth()->user()->notifikasis()
    ->unread()
    ->update(['status' => 'read', 'dibaca_at' => now()]);
```

### Custom Export

```php
// Create new export class
class CustomExport implements FromCollection, WithHeadings, WithStyles {
    public function collection() {
        return Transaksi::all();
    }
    
    public function headings(): array {
        return ['Column1', 'Column2'];
    }
    
    public function styles(Worksheet $sheet) {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

// Use it
Excel::download(new CustomExport(), 'export.xlsx');
```

---

## 🐛 Troubleshooting

### Issue: Notification bell not showing

**Solution**:
```php
// 1. Check migration ran
php artisan migrate:status

// 2. Verify User model has relationship
// app/Models/User.php
public function notifikasis(): HasMany {
    return $this->hasMany(Notifikasi::class, 'id_user', 'id');
}

// 3. Clear cache
php artisan cache:clear
php artisan view:clear
```

### Issue: Export Excel tidak berfungsi

**Solution**:
```bash
# 1. Install maatwebsite/excel
composer require maatwebsite/excel

# 2. Publish config
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"

# 3. Test
php artisan tinker
>>> Excel::download(new TransaksiExport, 'test.xlsx')
```

### Issue: Charts not rendering

**Solution**:
```html
<!-- 1. Verify Chart.js library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<!-- 2. Check data variables -->
<!-- In Blade -->
@json($chartData)

<!-- 3. Browser console -->
console.log(chartLabels, chartData);
```

### Issue: Status transition not working

**Solution**:
```php
// 1. Verify status enum values match
// In migration
$table->enum('status', [
    'menunggu',
    'dalam_antrian',
    'sedang_diproses',
    'siap_ambil',
    'diambil'
]);

// 2. In Model
public function getAvailableNextStatuses() {
    return match($this->status) {
        'menunggu' => ['dalam_antrian'],
        // ...
    };
}

// 3. Check validation in controller
$request->validate([
    'status' => 'in:' . implode(',', $this->transaksi->getAvailableNextStatuses())
]);
```

### Issue: Poin not calculated

**Solution**:
```php
// 1. Check Member has poin, tier columns
php artisan migrate:status
// Verify 2026_01_27_000002_add_loyalty_to_member

// 2. Test poin calculation
php artisan tinker
>>> $member = Member::first();
>>> $member->addPoin(100, 'Transaksi', 1);

// 3. Verify relationship
>>> $member->poinHistories()->get();
```

---

## 📚 References & Resources

### Laravel Documentation
- [Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)
- [Query Builder](https://laravel.com/docs/queries)
- [Migrations](https://laravel.com/docs/migrations)
- [Blade Templating](https://laravel.com/docs/blade)

### Package Documentation
- [Laravel Excel](https://docs.laravel-excel.com/)
- [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)
- [Chart.js](https://www.chartjs.org/docs/latest/)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)

### Code Examples Repository
All code examples in this documentation can be found in the corresponding files listed in each feature section.

---

## ✅ Completion Checklist

- [x] Feature #1: Dashboard Owner dengan Grafik
- [x] Feature #2: Print Struk Transaksi
- [x] Feature #3: Status Transaksi Bertingkat
- [x] Feature #4: Laporan & Export
- [x] Feature #5: Member Loyalty Program
- [x] Feature #6: Admin Dashboard
- [x] Feature #7: Notifikasi & Alert System

**Total Features Completed**: 7/7 ✅

---

**Last Updated**: 27 Januari 2026
**Status**: 🟢 PRODUCTION READY
**Version**: 1.0.0
