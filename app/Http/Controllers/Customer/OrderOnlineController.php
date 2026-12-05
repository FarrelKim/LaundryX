<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderOnline;
use App\Models\OrderOnlineDetail;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Outlet;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OrderOnlineController extends Controller
{
    /**
     * Show member login/selection for ordering
     */
    public function selectMember()
    {
        $outlets = Outlet::all();
        return view('customer.order-online.select-member', compact('outlets'));
    }

    /**
     * Register a new member from order-online flow
     */
    public function registerMember(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tlp' => 'required|string|max:20|unique:tb_member,tlp',
            'alamat' => 'nullable|string|max:255',
        ]);

        $member = Member::create([
            'nama' => $validated['nama'],
            'tlp' => $validated['tlp'],
            'alamat' => $validated['alamat'] ?? null,
        ]);

        return redirect()->route('customer.order-online.select-member')
            ->with('success', 'Member baru berhasil didaftarkan. Silakan lanjutkan pesanan menggunakan nomor telepon ini.')
            ->with('phone', $member->tlp);
    }

    /**
     * Store member and start order
     */
    public function startOrder(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'id_outlet' => 'required|exists:tb_outlet,id'
        ]);

        // Find member by phone - exact match
        $member = Member::where('tlp', $validated['phone'])->first();

        if (!$member) {
            return back()
                ->withInput()
                ->withErrors(['phone' => 'Nomor telepon ' . $validated['phone'] . ' tidak terdaftar. Silakan buat akun member baru atau gunakan nomor lain.']);
        }

        $outlet = Outlet::find($validated['id_outlet']);

        if (!$outlet) {
            return back()
                ->withInput()
                ->withErrors(['id_outlet' => 'Outlet tidak ditemukan.']);
        }

        // Get pakets from outlet
        $pakets = Paket::where('id_outlet', $outlet->id)->get();

        return view('customer.order-online.create', compact('member', 'outlet', 'pakets'));
    }

    /**
     * Store new order
     */
    public function store(Request $request)
    {
        // Temporary debug logging to capture failing requests (remove after diagnosis)
        try {
            Log::info('OrderOnlineController@store called', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'payload' => $request->except(['_token', 'bukti_pembayaran'])
            ]);
        } catch (\Exception $e) {
            // ensure logging doesn't break the request flow
            // swallow silently
        }

        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'id_outlet' => 'required|exists:tb_outlet,id',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string',
            'jadwal_jemput' => 'required|date_format:Y-m-d\TH:i',
            'tipe_layanan' => 'required|in:jemput_antar,ambil_sendiri',
            'biaya_jemput_antar' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'required|in:cash,transfer,qris',
            'paket_id.*' => 'required|exists:tb_paket,id',
            'berat.*' => 'required|numeric|min:0.1',
        ]);

        DB::beginTransaction();

        try {
            // Calculate total
            $totalHarga = 0;
            $totalBerat = 0;

            // Create order
            $order = OrderOnline::create([
                'id_member' => $request->id_member,
                'id_outlet' => $request->id_outlet,
                'kode_order' => OrderOnline::generateKodeOrder(),
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->catatan,
                'jadwal_jemput' => $request->jadwal_jemput,
                'tipe_layanan' => $request->tipe_layanan,
                'biaya_jemput_antar' => $request->tipe_layanan === 'jemput_antar' ? ($request->biaya_jemput_antar ?? 0) : 0,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Add items
            foreach ($request->paket_id as $key => $paketId) {
                $paket = Paket::find($paketId);
                $berat = $request->berat[$key];
                $subtotal = $paket->harga * $berat;

                OrderOnlineDetail::create([
                    'id_order_online' => $order->id,
                    'id_paket' => $paketId,
                    'berat' => $berat,
                    'harga_satuan' => $paket->harga,
                    'subtotal' => $subtotal,
                ]);

                $totalHarga += $subtotal;
                $totalBerat += $berat;
            }

            // Update order totals
            $order->update([
                'total_berat' => $totalBerat,
                'total_harga' => $totalHarga,
                'total_pembayaran' => $totalHarga + $order->biaya_jemput_antar,
                // All payment methods start as "belum_bayar" - only QRIS/Transfer need to be verified
                'status_pembayaran' => 'belum_bayar',
            ]);

            // Create Transaksi entry for kasir automatically
            try {
                $transaksi = $this->createTransaksiForKasir($order, $request);
                Log::info('Transaksi created', ['transaksi_id' => $transaksi->id]);
            } catch (\Exception $e) {
                Log::error('createTransaksiForKasir failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                throw $e;
            }

            // Create notification for admin/kasir about new online order
            try {
                $this->sendOrderNotification($order, $transaksi);
                Log::info('Notifications sent');
            } catch (\Exception $e) {
                Log::error('sendOrderNotification failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                throw $e;
            }

            DB::commit();
            Log::info('DB committed for order', ['order_id' => $order->id]);

            // Redirect based on payment method
            if ($request->metode_pembayaran === 'cash') {
                // Cash payment - show order detail with instruction to pay to courier
                Log::info('Redirecting to order show (cash)', ['route' => route('customer.order-online.show', ['orderOnline' => $order->id])]);
                return redirect()->route('customer.order-online.show', ['orderOnline' => $order->id])
                    ->with('success', 'Pesanan berhasil dibuat. Silakan bayar langsung ke petugas yang akan menjemput. Kode Pesanan: ' . $order->kode_order);
            } else {
                // Transfer or QRIS - redirect to payment page
                Log::info('Redirecting to order show (non-cash)', ['route' => route('customer.order-online.show', ['orderOnline' => $order->id])]);
                return redirect()->route('customer.order-online.show', ['orderOnline' => $order->id])
                    ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran. Kode Pesanan: ' . $order->kode_order);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('OrderOnlineController::store exception', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // If order was created but a downstream task failed (transaksi/notification),
            // redirect user to order detail so they can see payment instructions instead of
            // being sent back to member selection.
            if (isset($order) && $order && isset($order->id)) {
                try {
                    return redirect()->route('customer.order-online.show', ['orderOnline' => $order->id])
                        ->with('error', 'Pesanan dibuat, namun terjadi error internal saat menyiapkan transaksi/notifikasi. Silakan cek detail pesanan.');
                } catch (\Exception $ex) {
                    // fallback to back if redirect fails
                }
            }

            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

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
            'id_order_online' => $order->id,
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
            $metodePembayaranLabel = 'Transfer';
            if ($order->metode_pembayaran === 'cash') {
                $metodePembayaranLabel = 'Cash';
            } elseif ($order->metode_pembayaran === 'qris') {
                $metodePembayaranLabel = 'QRIS';
            }
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $detail->id_paket,
                'qty' => $detail->berat,
                'keterangan' => 'Pesanan Online - ' . $order->kode_order . ' (' . $metodePembayaranLabel . ')',
            ]);
        }

        return $transaksi;
    }

    /**
     * Send notification to admin/kasir about new online order
     */
    private function sendOrderNotification(OrderOnline $order, Transaksi $transaksi)
    {
        $outlet = $order->outlet;
        $member = $order->member;
        
        // Message for notification
        $pesan = "Pesanan online baru dari {$member->nama} - {$order->kode_order}";
        $pesan .= " | Outlet: {$outlet->nama}";
        $pesan .= " | Total: Rp " . number_format($order->total_pembayaran, 0, ',', '.');
        
        // Send notification to admin
        Notifikasi::create([
            'tipe' => 'order_online',
            'pesan' => $pesan,
            'status' => 'unread',
            'id_transaksi' => $transaksi->id,
            'id_member' => $order->id_member,
            'id_user' => null,  // For admin (all)
        ]);
        
        // Send notification to kasir at outlet
        $kasirList = User::where('id_outlet', $order->id_outlet)
                        ->where('role', 'kasir')
                        ->get();
        
        foreach ($kasirList as $kasir) {
            Notifikasi::create([
                'tipe' => 'order_online',
                'pesan' => $pesan,
                'status' => 'unread',
                'id_transaksi' => $transaksi->id,
                'id_member' => $order->id_member,
                'id_user' => $kasir->id,
            ]);
        }
    }

    /**
     * Update payment method
     */
    public function updatePembayaran(Request $request, OrderOnline $orderOnline)
    {
        // Validate that order is not paid yet
        if ($orderOnline->status_pembayaran === 'lunas') {
            return back()->with('error', 'Tidak dapat mengubah metode pembayaran untuk pesanan yang sudah dibayar');
        }
        $validated = $request->validate([
            'metode_pembayaran' => 'required|in:cash,transfer,qris',
            'catatan_pembayaran' => 'nullable|string|max:255'
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran harus dipilih',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid',
            'catatan_pembayaran.max' => 'Catatan pembayaran maksimal 255 karakter'
        ]);

        DB::beginTransaction();
        try {
            // Update order payment method (keep existing catatan if not provided)
            $orderOnline->update([
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'catatan_pembayaran' => $validated['catatan_pembayaran'] ?? $orderOnline->catatan_pembayaran
            ]);

            // Update related transaksi keterangan if exists
            $transaksi = Transaksi::where('id_member', $orderOnline->id_member)
                ->whereDate('tgl', $orderOnline->created_at->toDateString())
                ->first();

            if ($transaksi) {
                $metodePembayaranLabel = 'Transfer';
                if ($validated['metode_pembayaran'] === 'cash') {
                    $metodePembayaranLabel = 'Cash';
                } elseif ($validated['metode_pembayaran'] === 'qris') {
                    $metodePembayaranLabel = 'QRIS';
                }

                // Fetch details and update each keterangan safely in PHP
                $details = DetailTransaksi::where('id_transaksi', $transaksi->id)->get();
                foreach ($details as $detail) {
                    $detail->keterangan = 'Pesanan Online - ' . ($orderOnline->kode_order ?? $orderOnline->id) . ' (' . $metodePembayaranLabel . ')';
                    $detail->save();
                }
            }

            DB::commit();

            return back()->with('success', 'Metode pembayaran berhasil diubah menjadi ' . 
                ($validated['metode_pembayaran'] === 'cash' ? 'Cash' : 'Transfer Bank'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show order detail
     */
    public function show(OrderOnline $orderOnline)
    {
        try { Log::info('OrderOnlineController@show reached', ['order_id' => $orderOnline->id, 'kode' => $orderOnline->kode_order]); } catch (\Exception $e) {}
        $orderOnline->load('member', 'outlet', 'details.paket');
        return view('customer.order-online.show', compact('orderOnline'));
    }

    /**
     * Download bukti pembayaran file safely via controller.
     */
    public function downloadBuktiPembayaran(OrderOnline $orderOnline)
    {
        if (!$orderOnline->bukti_pembayaran || !Storage::disk('public')->exists($orderOnline->bukti_pembayaran)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        $path = storage_path('app/public/' . $orderOnline->bukti_pembayaran);

        if (!file_exists($path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }

    /**
     * Upload bukti pembayaran
     */
    public function uploadBuktiPembayaran(Request $request, OrderOnline $orderOnline)
    {
        // Allow upload for transfer and QRIS methods
        if (!in_array($orderOnline->metode_pembayaran, ['transfer', 'qris'])) {
            return back()->with('error', 'Upload bukti pembayaran hanya tersedia untuk metode Transfer atau QRIS');
        }

        // Validate that order is not paid yet
        if ($orderOnline->status_pembayaran === 'lunas') {
            return back()->with('error', 'Pesanan sudah dibayar, tidak perlu upload bukti lagi');
        }

        $validated = $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih file bukti pembayaran',
            'bukti_pembayaran.image' => 'File harus berupa gambar',
            'bukti_pembayaran.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau GIF',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 5MB'
        ]);

        try {
            // Delete old file if exists (use public disk)
            if ($orderOnline->bukti_pembayaran && Storage::disk('public')->exists($orderOnline->bukti_pembayaran)) {
                Storage::disk('public')->delete($orderOnline->bukti_pembayaran);
            }

            // Store new file
            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            // Update order
            $orderOnline->update([
                'bukti_pembayaran' => $path,
                'tgl_upload_bukti' => now(),
            ]);

            return back()->with('success', '✓ Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat upload: ' . $e->getMessage());
        }
    }

    /**
     * Show order list for member
     */
    public function myOrders(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);

        $member = Member::where('tlp', $request->phone)->first();

        if (!$member) {
            return back()->with('error', 'Nomor telepon tidak ditemukan');
        }

        $orders = OrderOnline::where('id_member', $member->id)
            ->with('outlet')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.order-online.my-orders', compact('member', 'orders'));
    }

    /**
     * Get pakets for outlet
     */
    public function getPakets(Request $request)
    {
        $pakets = Paket::where('id_outlet', $request->outlet_id)->get([
            'id',
            'nama_paket',
            'jenis',
            'harga',
            'id_outlet'
        ]);

        return response()->json($pakets);
    }

    /**
     * Search outlets
     */
    public function searchOutlets(Request $request)
    {
        $outlets = Outlet::when($request->q, function ($query) use ($request) {
            $query->where('nama', 'like', "%{$request->q}%")
                  ->orWhere('alamat', 'like', "%{$request->q}%");
        })->get();

        return response()->json($outlets);
    }
}
