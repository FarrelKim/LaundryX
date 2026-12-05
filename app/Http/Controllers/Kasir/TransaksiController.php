<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Member;
use App\Models\DetailTransaksi;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TransaksiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        $query = Transaksi::with('member', 'user', 'outlet');
        
        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        }
        
        $transaksis = $query->latest()->paginate(10);
        return view('kasir.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $members = Member::all();
        
        if ($isAdmin) {
            return back()->with('error', 'Admin tidak dapat membuat transaksi langsung');
        }
        
        $pakets = Paket::where('id_outlet', $user->id_outlet)->get();
        
        return view('kasir.transaksi.create', compact('members', 'pakets'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        if ($isAdmin) {
            return back()->with('error', 'Admin tidak dapat membuat transaksi');
        }

        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'tgl' => 'required|date',
            'batas_waktu' => 'required|date|after:tgl',
            'biaya_tambahan' => 'required|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'pajak' => 'required|integer|min:0',
            'paket' => 'required|array|min:1',
            'paket.*.id_paket' => 'required|exists:tb_paket,id',
            'paket.*.qty' => 'required|numeric|min:0.1',
            'paket.*.keterangan' => 'nullable|string',
        ]);

        $member = Member::find($request->id_member);
        
        // Calculate subtotal
        $subtotal = 0;
        foreach ($request->paket as $item) {
            $paket = Paket::find($item['id_paket']);
            $subtotal += $paket->harga * $item['qty'];
        }

        // Auto-apply member tier diskon if not manually overridden
        $diskon = $request->diskon ?? 0;
        if (!$request->filled('diskon') && $member) {
            $tierInfo = $member->getTierInfo();
            $diskon = $tierInfo['diskon']; // e.g., 5, 10, 15 for percentage
        }

        $transaksi = Transaksi::create([
            'id_outlet' => $user->id_outlet,
            'kode_invoice' => 'INV-' . date('YmdHis') . Str::random(4),
            'id_member' => $request->id_member,
            'tgl' => $request->tgl,
            'batas_waktu' => $request->batas_waktu,
            'biaya_tambahan' => $request->biaya_tambahan,
            'diskon' => $diskon,
            'pajak' => $request->pajak,
            'status' => 'menunggu',
            'dibayar' => 'no',
            'id_user' => $user->id,
        ]);

        foreach ($request->paket as $item) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $item['id_paket'],
                'qty' => $item['qty'],
                'keterangan' => $item['keterangan'] ?? '',
            ]);
        }

        return redirect()->route('kasir.transaksi.show', $transaksi)->with('success', 'Transaksi berhasil dibuat. Diskon otomatis: ' . $diskon . '%');
    }

    public function show(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        return view('kasir.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);
        $user = Auth::user();
        $members = Member::all();
        
        // If admin, get pakets from transaksi's outlet, otherwise from user's outlet
        $pakets = $user->role === 'admin' 
            ? Paket::where('id_outlet', $transaksi->id_outlet)->get()
            : Paket::where('id_outlet', $user->id_outlet)->get();
        
        return view('kasir.transaksi.edit', compact('transaksi', 'members', 'pakets'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'status' => 'required|in:menunggu,dalam_antrian,sedang_diproses,siap_ambil,diambil',
            'dibayar' => 'required|in:yes,no,belum_dibayar',
            'tgl_bayar' => 'nullable|date',
        ]);

        $transaksi->update($request->only('id_member', 'status', 'dibayar', 'tgl_bayar'));

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaksi $transaksi)
    {
        $this->authorize('delete', $transaksi);
        $transaksi->delete();
        
        return redirect()->route('kasir.transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }

    public function print(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        $transaksi->load('member', 'user', 'outlet', 'detailTransaksis.paket');
        
        return view('kasir.transaksi.print', compact('transaksi'));
    }

    /**
     * Verify uploaded bukti pembayaran for transaksi linked to an OrderOnline.
     * Marks transaksi as paid and order as lunas.
     */
    public function verifyBukti(Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        // Ensure there's a linked order with bukti
        if (!$transaksi->orderOnline || !$transaksi->orderOnline->bukti_pembayaran) {
            return back()->with('error', 'Tidak ditemukan bukti pembayaran yang dapat diverifikasi untuk transaksi ini.');
        }

        try {
            // Check if already paid
            if ($transaksi->dibayar === 'yes') {
                return back()->with('warning', 'Transaksi ini sudah ditandai sebagai lunas sebelumnya.');
            }

            // Begin transaction
            DB::beginTransaction();

            // Update transaksi as paid
            $transaksi->dibayar = 'yes';
            $transaksi->tgl_bayar = now();
            $transaksi->save();

            // Update order online status as paid
            $transaksi->orderOnline->update([
                'status_pembayaran' => 'lunas',
                'tgl_pembayaran_dikonfirmasi' => now()
            ]);

            DB::commit();

            // Force fresh DB query to verify update
            $orderId = $transaksi->orderOnline->id;
            $freshOrder = \App\Models\OrderOnline::where('id', $orderId)->first();
            
            Log::info('After Eloquent update in transaction', [
                'order_id' => $orderId,
                'status_pembayaran_fresh' => $freshOrder->status_pembayaran ?? 'NULL',
            ]);

            // Ensure DB-level update in case Eloquent didn't persist due to caching/transactions
            try {
                if ($transaksi->orderOnline && $transaksi->orderOnline->id) {
                    $affected = DB::table('order_onlines')->where('id', $transaksi->orderOnline->id)->update([
                        'status_pembayaran' => 'lunas',
                        'tgl_pembayaran_dikonfirmasi' => now()
                    ]);
                    Log::info('Raw DB update executed', [
                        'order_id' => $transaksi->orderOnline->id,
                        'affected_rows' => $affected,
                    ]);
                }
            } catch (\Exception $ex) {
                Log::warning('Raw DB update for order_onlines failed: ' . $ex->getMessage(), ['order_id' => $transaksi->orderOnline->id ?? null]);
            }

            // Force fresh query after all updates
            $order = \App\Models\OrderOnline::where('id', $orderId)->first();
            Log::info('Bukti pembayaran diverifikasi oleh kasir', [
                'transaksi_id' => $transaksi->id,
                'order_id' => $order->id ?? null,
                'order_status_pembayaran' => $order->status_pembayaran ?? null,
            ]);

            // Return success with detailed message
            return back()->with('success', '✅ Bukti pembayaran berhasil diverifikasi! Status pesanan ' . ($order->kode_order ?? $transaksi->orderOnline->kode_order ?? '') . ' sekarang adalah LUNAS.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error verifying bukti pembayaran: ' . $e->getMessage(), [
                'transaksi_id' => $transaksi->id,
                'order_id' => $transaksi->orderOnline->id ?? null
            ]);
            return back()->with('error', 'Gagal memverifikasi bukti: ' . $e->getMessage());
        }
    }

    public function verifyCash(Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        // Ensure there's a linked order and payment method is cash
        if (!$transaksi->orderOnline) {
            return back()->with('error', 'Transaksi ini tidak terkait dengan pesanan online.');
        }

        if (($transaksi->orderOnline->metode_pembayaran ?? '') !== 'cash') {
            return back()->with('error', 'Verifikasi cash hanya berlaku untuk metode pembayaran Cash.');
        }

        try {
            if ($transaksi->dibayar === 'yes') {
                return back()->with('warning', 'Transaksi ini sudah ditandai sebagai lunas sebelumnya.');
            }

            DB::beginTransaction();

            $transaksi->dibayar = 'yes';
            $transaksi->tgl_bayar = now();
            $transaksi->save();

            $transaksi->orderOnline->update([
                'status_pembayaran' => 'lunas',
                'tgl_pembayaran_dikonfirmasi' => now()
            ]);

            DB::commit();

            // Ensure DB-level update
            try {
                if ($transaksi->orderOnline && $transaksi->orderOnline->id) {
                    $affected = DB::table('order_onlines')->where('id', $transaksi->orderOnline->id)->update([
                        'status_pembayaran' => 'lunas',
                        'tgl_pembayaran_dikonfirmasi' => now()
                    ]);
                    Log::info('Raw DB update (cash) executed', [
                        'order_id' => $transaksi->orderOnline->id,
                        'affected_rows' => $affected,
                    ]);
                }
            } catch (\Exception $ex) {
                Log::warning('Raw DB update for order_onlines failed (cash): ' . $ex->getMessage(), ['order_id' => $transaksi->orderOnline->id ?? null]);
            }

            // Force fresh query after all updates
            $orderId = $transaksi->orderOnline->id;
            $order = \App\Models\OrderOnline::where('id', $orderId)->first();
            Log::info('Pembayaran (cash) diverifikasi oleh kasir', [
                'transaksi_id' => $transaksi->id,
                'order_id' => $order->id ?? null,
                'order_status_pembayaran' => $order->status_pembayaran ?? null,
            ]);

            return back()->with('success', 'Pembayaran tunai berhasil diverifikasi dan pesanan ditandai LUNAS.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error verifying cash payment: ' . $e->getMessage(), [
                'transaksi_id' => $transaksi->id,
                'order_id' => $transaksi->orderOnline->id ?? null
            ]);
            return back()->with('error', 'Gagal memverifikasi pembayaran tunai: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        $request->validate([
            'status' => 'required|in:menunggu,dalam_antrian,sedang_diproses,siap_ambil,diambil'
        ]);

        $oldStatus = $transaksi->status;
        $newStatus = $request->status;

        $transaksi->update([
            'status' => $newStatus
        ]);

        // Add poin ketika transaksi selesai dan dibayar
        if ($newStatus === 'diambil' && $transaksi->dibayar === 'yes') {
            $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                return $detail->paket->harga * $detail->qty;
            });

            $transaksi->member->addPoin(
                $subtotal,
                $transaksi->id,
                'Poin dari transaksi ' . $transaksi->kode_invoice
            );
        }

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Status transaksi berhasil diperbarui');
    }

    // Helper method untuk kalkulasi transaksi
    public function getTransaksiDetail($transaksi)
    {
        $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
            return $detail->paket->harga * $detail->qty;
        });

        $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
        $subtotalAfterDiskon = $subtotal - $diskonAmount;
        $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
        $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;

        return [
            'subtotal' => $subtotal,
            'diskon_persen' => $transaksi->diskon,
            'diskon_amount' => $diskonAmount,
            'subtotal_after_diskon' => $subtotalAfterDiskon,
            'pajak_persen' => $transaksi->pajak,
            'pajak_amount' => $pajakAmount,
            'biaya_tambahan' => $transaksi->biaya_tambahan,
            'total' => $total,
            'member_tier' => $transaksi->member->tier ?? 'bronze',
            'tier_info' => $transaksi->member->getTierInfo() ?? [],
        ];
    }
}
