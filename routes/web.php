<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\TransaksiController as KasirTransaksiController;
use App\Http\Controllers\Kasir\FinancialReportController;
use App\Http\Controllers\Kasir\MemberController as KasirMemberController;
use App\Http\Controllers\Customer\OrderOnlineController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Notification open route (mark read and redirect to target)
Route::middleware(['auth'])->get('/notification/{id}/open', [\App\Http\Controllers\Admin\NotificationController::class, 'open'])->name('notification.open');

// Admin Routes
Route::middleware(['auth', 'checkRole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Notification Routes
    Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
    Route::get('/notification/unread', [NotificationController::class, 'unread'])->name('notification.unread');
    Route::post('/notification/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notification.mark-read');
    Route::post('/notification/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notification.mark-all-read');
    Route::delete('/notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
    Route::get('/notification/filter', [NotificationController::class, 'filter'])->name('notification.filter');
    
    Route::resource('outlet', OutletController::class);
    Route::resource('member', MemberController::class);
    Route::get('/member/{member}/loyalty', function($id) {
        $member = \App\Models\Member::findOrFail($id);
        $poinHistories = $member->poinHistories()->latest()->paginate(20);
        return view('admin.member.loyalty', compact('member', 'poinHistories'));
    })->name('member.loyalty');
    Route::resource('paket', PaketController::class);
    Route::resource('user', UserController::class);
    Route::resource('transaksi', AdminTransaksiController::class);
});

// Kasir Routes
Route::middleware(['auth', 'checkRole:kasir,admin'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');
    Route::resource('transaksi', KasirTransaksiController::class);
    Route::get('/transaksi/{transaksi}/print', [KasirTransaksiController::class, 'print'])->name('transaksi.print');
    Route::post('/transaksi/{transaksi}/update-status', [KasirTransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');
    Route::post('/transaksi/{transaksi}/verify-bukti', [KasirTransaksiController::class, 'verifyBukti'])->name('transaksi.verifyBukti');
    Route::post('/transaksi/{transaksi}/verify-cash', [KasirTransaksiController::class, 'verifyCash'])->name('transaksi.verifyCash');
    
    // Member routes
    Route::post('/member/store', [KasirMemberController::class, 'store'])->name('member.store');
    Route::get('/member/create', [KasirMemberController::class, 'create'])->name('member.create');
    Route::get('/member/search', [KasirMemberController::class, 'search'])->name('member.search');
    
    // Laporan routes
    Route::get('/laporan', [\App\Http\Controllers\Kasir\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-excel', [\App\Http\Controllers\Kasir\LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    Route::get('/laporan/export-pdf', [\App\Http\Controllers\Kasir\LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    
    // Financial Report routes
    Route::get('/financial', [FinancialReportController::class, 'index'])->name('financial.index');
    Route::get('/financial/export-excel', [FinancialReportController::class, 'exportExcel'])->name('financial.exportExcel');
    Route::get('/financial/export-pdf', [FinancialReportController::class, 'exportPdf'])->name('financial.exportPdf');
});

// Owner Routes
Route::middleware(['auth', 'checkRole:owner,admin'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
});

// Customer Order Online Routes
Route::prefix('order-online')->name('customer.order-online.')->group(function () {
    Route::get('/', [OrderOnlineController::class, 'selectMember'])->name('select-member');
    // Allow GET access to /order-online/start to avoid 404 when accessed by browser
    Route::get('/start', function () {
        return redirect()->route('customer.order-online.select-member');
    });
    Route::post('/start', [OrderOnlineController::class, 'startOrder'])->name('start');
    Route::post('/register-member', [OrderOnlineController::class, 'registerMember'])->name('register-member');
    Route::post('/store', [OrderOnlineController::class, 'store'])->name('store');
    Route::post('/my-orders', [OrderOnlineController::class, 'myOrders'])->name('my-orders');
    Route::get('/{orderOnline}/bukti-pembayaran/download', [OrderOnlineController::class, 'downloadBuktiPembayaran'])->name('download-bukti');
    Route::get('/api/search-outlets', [OrderOnlineController::class, 'searchOutlets'])->name('api.search-outlets');
    Route::get('/api/pakets', [OrderOnlineController::class, 'getPakets'])->name('api.pakets');
    Route::get('/{orderOnline}', [OrderOnlineController::class, 'show'])->name('show');
    Route::post('/{orderOnline}/bukti-pembayaran', [OrderOnlineController::class, 'uploadBuktiPembayaran'])->name('upload-bukti');
    Route::put('/{orderOnline}/pembayaran', [OrderOnlineController::class, 'updatePembayaran'])->name('update-pembayaran');
});

// Simple order flow (test replacement)
Route::prefix('order-simple')->name('order-simple.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Customer\SimpleOrderController::class, 'index'])->name('index');
    Route::post('/start', [\App\Http\Controllers\Customer\SimpleOrderController::class, 'start'])->name('start');
    Route::post('/store', [\App\Http\Controllers\Customer\SimpleOrderController::class, 'store'])->name('store');
    Route::get('/{id}', [\App\Http\Controllers\Customer\SimpleOrderController::class, 'show'])->name('show');
});

