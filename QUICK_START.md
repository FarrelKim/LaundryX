# 🎉 Sistem Pengelolaan Laundry - Quick Start Guide

## 📱 Akses Aplikasi

### URL
```
http://localhost/ProjUPKDeni_PengelolaLaundry/public
```

### Default Credentials
```
Username: admin
Password: 123456
```

---

## 👥 Roles & Features Access

### 👨‍💼 Admin
**URL**: `/admin/dashboard`

**Available Features**:
- 📊 Dashboard dengan analytics
- 🔔 Notifikasi & Alert system
- 👥 Member management
- 🏪 Outlet management
- 📦 Paket management
- 👤 User management

### 💼 Kasir
**URL**: `/kasir/dashboard`

**Available Features**:
- 📝 Create/manage transaksi
- 🖨️ Print struk
- 📊 Update status transaksi (5-level)
- 📋 Laporan dengan export (Excel/PDF)

### 👔 Owner
**URL**: `/owner/dashboard`

**Available Features**:
- 📊 Dashboard dengan 3 grafik
- 📈 Revenue trend analysis
- 🏆 Top outlet ranking

---

## 🚀 Quick Feature Demo

### 1️⃣ Admin Dashboard
```
1. Login as admin
2. Click "Dashboard" di sidebar
3. Lihat overview stats, revenue chart, outlet performance
4. Scroll ke bawah untuk recent transactions
```

### 2️⃣ Notification System
```
1. Login sebagai user
2. Lihat notification bell di navbar
3. Klik untuk dropdown menu
4. Klik "Lihat Semua Notifikasi" untuk full page
5. Filter by tipe atau status
```

### 3️⃣ Create Transaction
```
1. Login as kasir
2. Click "Transaksi" di sidebar
3. Click "Tambah Transaksi Baru"
4. Isi form (member, outlet, paket)
5. Submit
```

### 4️⃣ Update Status
```
1. Buka transaksi dari list
2. Lihat timeline status dengan 5 level
3. Klik button untuk next status
4. Konfirmasi perubahan
```

### 5️⃣ Print Receipt
```
1. Buka transaksi detail
2. Klik button "Print" atau print icon
3. Pilih printer thermal (80mm)
4. Print!
```

### 6️⃣ Generate Report
```
1. Click "Laporan" di kasir sidebar
2. Set filters (tanggal, status, member)
3. Review summary cards
4. Click "Export Excel" atau "Export PDF"
5. File akan didownload
```

### 7️⃣ View Member Loyalty
```
1. Login as admin
2. Click "Member" di sidebar
3. Click salah satu member
4. Tab "Loyalty" menampilkan poin history
5. Lihat tier progress
```

---

## 📊 Feature Overview

| Fitur | Status | User |
|-------|--------|------|
| Admin Dashboard | ✅ | Admin |
| Notifikasi System | ✅ | Admin |
| Transaction Management | ✅ | Kasir |
| 5-Level Status | ✅ | Kasir |
| Print Receipt | ✅ | Kasir |
| Report & Export | ✅ | Kasir |
| Loyalty Program | ✅ | Member/Admin |
| Owner Analytics | ✅ | Owner |

---

## 🔍 Key Metrics

### Loyalty Tiers
```
Bronze (🥉)     → 0-999 poin     → 0% diskon, 1x poin
Silver (🥈)     → 1000-4999     → 5% diskon, 1.25x poin
Gold (🥇)       → 5000-9999     → 10% diskon, 1.5x poin
Platinum (💎)   → 10000+        → 15% diskon, 2.5x poin
```

### Status Progression
```
⏳ Menunggu → 📋 Dalam Antrian → 🔄 Sedang Diproses → ✅ Siap Ambil → 🎉 Diambil
```

### Notification Types
```
💳 Belum Bayar   → Alert unpaid transactions
🎉 Promo         → Promotional information
🔔 Reminder      → General reminders
⏰ Batas Waktu   → Deadline warnings
```

---

## 📁 Documentation Files

```
📄 README.md                              ← You are here
📄 PROJECT_COMPLETION_REPORT.md           ← Full project report
📄 FEATURES_SUMMARY.md                    ← Feature overview
📄 FEATURES_ADMIN_DASHBOARD_NOTIFIKASI.md ← Dashboard & notification details
📄 IMPLEMENTATION_GUIDE.md                ← Complete dev guide
```

---

## 🛠️ Setup Commands

```bash
# Clone/enter project directory
cd d:\laragon\www\ProjUPKDeni_PengelolaLaundry

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Start development server
php artisan serve
```

---

## 🐛 Troubleshooting

### Issue: Page not loading
- Check if Laravel server is running: `php artisan serve`
- Verify URL is correct: `http://localhost:8000/...`
- Clear cache: `php artisan cache:clear`

### Issue: Database error
- Run migrations: `php artisan migrate`
- Check .env database configuration
- Ensure MySQL is running

### Issue: Export not working
- Check if packages installed: `composer show | grep excel`
- If not: `composer require maatwebsite/excel`
- Republish config: `php artisan vendor:publish`

### Issue: Charts not displaying
- Check browser console for JS errors
- Verify Chart.js library loaded
- Ensure data variables are passed from controller

---

## 📞 Support

### For Feature Questions
→ See IMPLEMENTATION_GUIDE.md

### For Code Structure
→ See PROJECT_COMPLETION_REPORT.md

### For Details
→ Check inline code comments

---

## ✅ Pre-Launch Checklist

- [x] All features implemented
- [x] Database migrations completed
- [x] Routes configured
- [x] Views rendered correctly
- [x] Models & relationships verified
- [x] Controllers functional
- [x] Documentation complete

**Status**: 🟢 **READY TO LAUNCH**

---

## 🎓 Learn More

### Technology Stack
- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5.3, Chart.js 4.4
- **Database**: MySQL
- **Tools**: Composer, PHP 8.2+

### Key Files to Explore
```
app/Http/Controllers/          ← All business logic
app/Models/                     ← Data models
resources/views/                ← UI templates
database/migrations/            ← Database schema
routes/web.php                  ← Route definitions
```

---

## 🚀 Next Steps

1. **Test All Features**: Go through each role and feature
2. **Customize**: Modify styling/colors in `resources/views/layouts/app.blade.php`
3. **Add Data**: Create outlets, members, pakets via admin panel
4. **Generate Reports**: Test export functionality
5. **Deploy**: Follow production deployment steps in IMPLEMENTATION_GUIDE.md

---

## 📌 Important Notes

⚠️ **Backup Database**: Before any major changes
⚠️ **Test Migrations**: Run in development first
⚠️ **Check Relationships**: Ensure data integrity
⚠️ **Monitor Logs**: Check `storage/logs/` for issues

---

**Last Updated**: 27 Januari 2026  
**Version**: 1.0.0  
**Status**: Production Ready ✅

---

## 🎉 Thank You!

Terima kasih telah menggunakan sistem Pengelolaan Laundry kami!

Untuk pertanyaan atau bug reports, silakan hubungi tim development.

**Happy Laundry Management! 🧺**
