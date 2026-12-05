# Dokumentasi Teknis: Fitur Multi-Tab Kasir

## Ringkasan Implementasi

Fitur multi-tab memungkinkan kasir untuk membuka jendela browser baru untuk membuat transaksi order online sambil mempertahankan dashboard kasir di tab utama. Implementasi menggunakan JavaScript native `window.open()` dan tidak memerlukan library tambahan.

## Arsitektur Sistem

```
┌──────────────────────────────────┐
│   Dashboard Kasir (Primary)      │
│   resources/views/kasir/         │
│   dashboard.blade.php            │
│                                  │
│  • openOrderTab()                │
│  • kasirWindowRef reference      │
└────────────────┬─────────────────┘
                 │
                 │ window.open()
                 ↓
┌──────────────────────────────────┐
│   Order Form (Secondary)         │
│   resources/views/customer/      │
│   order-online/                  │
│   select-member.blade.php        │
│   create.blade.php               │
│                                  │
│  • closeOrderTab()               │
│  • Route: customer.order-online  │
└──────────────────────────────────┘
```

## Komponen yang Dimodifikasi

### 1. Dashboard Kasir
**File:** `resources/views/kasir/dashboard.blade.php`

**Perubahan:**
- Menambahkan tombol besar "Buat Tab Order Baru"
- Menambahkan CSS styling untuk hover effect
- Menambahkan section @section('scripts') dengan fungsi JavaScript

**Kode Utama:**
```blade
<button onclick="openOrderTab()" class="btn btn-lg btn-success">
    <i class="fas fa-window-maximize me-2"></i>Buat Tab Order Baru
</button>
```

**JavaScript:**
```javascript
function openOrderTab() {
    const orderWindow = window.open(
        '{{ route("customer.order-online.select-member") }}',
        'OrderTab',
        'width=1200,height=800,left=100,top=100'
    );
    
    if (orderWindow) {
        orderWindow.focus();
    } else {
        alert('Popup diblokir. Silahkan izinkan popup di browser Anda.');
    }
}
```

### 2. Halaman Pilih Member (Welcome)
**File:** `resources/views/customer/order-online/select-member.blade.php`

**Perubahan:**
- Menambahkan tombol "Kembali ke Kasir" di header
- Menambahkan fungsi JavaScript `closeOrderTab()`

**Kode:**
```blade
<button type="button" class="btn btn-warning btn-sm" onclick="closeOrderTab()">
    <i class="fas fa-arrow-left me-2"></i>Kembali ke Kasir
</button>
```

**JavaScript:**
```javascript
function closeOrderTab() {
    const confirmed = confirm('Apakah Anda ingin kembali ke halaman kasir?');
    if (confirmed) {
        window.close();
        if (!window.closed) {
            window.location.href = '{{ route("kasir.dashboard") }}';
        }
    }
}
```

### 3. Halaman Buat Pesanan
**File:** `resources/views/customer/order-online/create.blade.php`

**Perubahan:**
- Menambahkan tombol "Kembali ke Kasir" di header
- Menambahkan fungsi JavaScript yang sama dengan select-member

## Routes yang Digunakan

### Rute Utama
```php
// Dashboard Kasir
Route::get('/kasir/dashboard', [KasirDashboardController::class, 'index'])
    ->name('kasir.dashboard');

// Order Online Selection
Route::get('/order-online/', [OrderOnlineController::class, 'selectMember'])
    ->name('customer.order-online.select-member');

// Order Online Creation
Route::post('/order-online/start', [OrderOnlineController::class, 'startOrder'])
    ->name('customer.order-online.start');

Route::post('/order-online/store', [OrderOnlineController::class, 'store'])
    ->name('customer.order-online.store');
```

Rute ini telah ada di `routes/web.php` dan tidak memerlukan perubahan.

## Teknologi yang Digunakan

### Client-Side
- **JavaScript ES6+**
  - `window.open()` - Membuka jendela baru
  - `window.close()` - Menutup jendela
  - `window.focus()` - Fokus ke jendela
  - Blade route helper untuk URL dynamic

- **CSS3**
  - Transform untuk hover effect
  - Box-shadow untuk visual feedback
  - Transition untuk smooth animation

### Server-Side
- **Laravel Blade**
  - `route()` helper untuk dynamic URL generation
  - `@section()` dan `@endsection()` untuk template inheritance

## Parameter window.open()

```javascript
window.open(
    url,           // URL yang akan dibuka
    'OrderTab',    // Nama window (untuk reuse)
    'width=1200,height=800,left=100,top=100'  // Features
)
```

**Feature String Breakdown:**
- `width=1200` - Lebar window 1200px
- `height=800` - Tinggi window 800px
- `left=100` - Posisi horizontal 100px dari kiri
- `top=100` - Posisi vertikal 100px dari atas

## Popup Blocker Handling

Implementasi ini menangani popup blocker dengan:

1. **Try-Catch implicit** - `if (orderWindow)` check
2. **Fallback navigation** - Jika window.close() gagal, gunakan `window.location.href`
3. **User alert** - Beritahu user jika popup diblokir

```javascript
if (orderWindow) {
    orderWindow.focus();  // Success
} else {
    alert('Popup diblokir'); // Fallback warning
}
```

## Session dan State Management

### Browser Storage (Optional)
Untuk implementasi lebih advanced, bisa tambahkan:

```javascript
// Di dashboard
sessionStorage.setItem('kasir_mode', 'active');
sessionStorage.setItem('last_transaction', transactionId);

// Di order tab
if (sessionStorage.getItem('kasir_mode')) {
    // Tahu bahwa berasal dari kasir dashboard
}
```

### Current Implementation
Saat ini menggunakan window reference sederhana:
```javascript
window.kasirWindowRef = window; // Stored reference
```

## Flow Diagram

```
User Login
    ↓
Dashboard Kasir Load
    ├─ openOrderTab() function ready
    ├─ View kasir.dashboard
    └─ Display "Buat Tab Order Baru" button
    ↓
User Click "Buat Tab Order Baru"
    ↓
JavaScript: window.open() triggered
    ├─ URL: /order-online/ (select-member view)
    ├─ Target: 'OrderTab'
    ├─ Features: 1200x800 positioned window
    └─ Focus to new window
    ↓
Order Tab Opened
    ├─ closeOrderTab() function ready
    ├─ View customer.order-online.select-member
    └─ Display "Kembali ke Kasir" button
    ↓
User Either:
    A) Fill form → Submit → Page redirect
    OR
    B) Click "Kembali ke Kasir" → closeOrderTab()
       ├─ Confirm dialog shown
       ├─ If yes: window.close()
       └─ If no close fails: window.location.href to kasir.dashboard
    ↓
Return to Dashboard Kasir (Primary Window)
    ├─ Tab remains open
    ├─ User can verify payment
    └─ Continue with validation
```

## Security Considerations

### CSRF Protection
```blade
<form action="{{ route('customer.order-online.store') }}" method="POST">
    @csrf  <!-- Laravel CSRF token -->
```

### Authentication Check
```php
// routes/web.php sudah dilindungi middleware
Route::middleware(['auth', 'checkRole:kasir,admin'])->prefix('kasir')
```

### Cross-Origin (Same-Origin)
- Kedua window berada di origin yang sama
- Tidak ada masalah CORS
- Session cookies share antara tab

## Performance Impact

### Memory Usage
- Setiap window.open() membuat context baru browser
- RAM usage: ~30-50MB per tab (tergantung browser)
- Manageable untuk usage kasir normal

### Network Impact
- Tab order load halaman baru
- CSS dan JS di-cache browser
- Network load minimal untuk subsequent opens

### Best Practices
1. Jangan buka lebih dari 5 tab sekaligus
2. Tutup tab order setelah selesai
3. Refresh kasir dashboard untuk update terbaru

## Testing Checklist

- [ ] Login dengan akun kasir
- [ ] Halaman dashboard loaded
- [ ] Tombol "Buat Tab Order Baru" visible dan clickable
- [ ] Klik tombol → tab baru terbuka
- [ ] Tab order menampilkan halaman welcome
- [ ] Tombol "Kembali ke Kasir" visible
- [ ] Klik "Kembali ke Kasir" → confirmation dialog
- [ ] Click OK → tab order closed
- [ ] Dashboard kasir tetap open di background
- [ ] Popup blocker scenario:
  - [ ] Enable popup blocker di browser
  - [ ] Klik tombol → alert dialog shown
  - [ ] Alert message jelas
- [ ] Form submission:
  - [ ] Fill order form dengan valid
  - [ ] Submit form → pesanan created
  - [ ] Dashboard kasir update otomatis
- [ ] Cross-browser:
  - [ ] Chrome/Chromium ✓
  - [ ] Firefox ✓
  - [ ] Edge ✓
  - [ ] Safari ✓

## Future Enhancements

### Potential Improvements
1. **Real-time Sync**
   ```javascript
   // Use SharedWorker atau Server-Sent Events
   // untuk sync antar tab secara real-time
   ```

2. **Tab Status Indicator**
   ```javascript
   // Tambahkan indicator di dashboard
   // untuk show jika order tab sedang open
   ```

3. **Session Storage Persistence**
   ```javascript
   // Simpan state untuk case window.close() fails
   sessionStorage.setItem('order_tab_active', true);
   ```

4. **Keyboard Shortcuts**
   ```javascript
   // Alt+O untuk open order tab
   // Alt+K untuk focus kasir
   ```

5. **Save Order Draft**
   ```javascript
   // Auto-save order form to localStorage
   // Restore saat user kembali
   ```

## Troubleshooting Guide

### Tab tidak terbuka
**Diagnosa:**
- Console: Check for JavaScript errors
- Browser settings: Popup blocker enabled?

**Solusi:**
1. Disable popup blocker
2. Clear browser cache
3. Try different browser
4. Check console for error messages

### Tombol "Kembali ke Kasir" tidak work
**Diagnosa:**
- Window context mungkin berbeda
- Fallback navigation mungkin tidak tersedia

**Solusi:**
1. Manual click browser back button
2. Open kasir.dashboard URL directly
3. Check if session still valid

### Data hilang saat switch tab
**Diagnosa:**
- Form tidak ter-save ke server
- Browser cache issue

**Solusi:**
1. Pastikan submit form sebelum switch
2. Check network tab untuk POST request
3. Refresh page untuk load latest data

## Maintenance

### Regular Checks
- Monitor browser compatibility
- Test dengan berbagai screen resolutions
- Verify routes masih accessible
- Check JavaScript compatibility

### Updates
- Update window.open() parameters jika needed
- Test dengan JavaScript framework updates
- Review Blade syntax compatibility

---

**Last Updated:** Februari 2026  
**Maintained By:** Development Team  
**Version:** 1.0
