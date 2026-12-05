<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Menampilkan notifikasi untuk user
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $notifikasi = $user->notifikasis()
            ->latest()
            ->paginate(15);

        return view('admin.notification.index', compact('notifikasi'));
    }

    /**
     * Menampilkan notifikasi unread
     */
    public function unread()
    {
        /** @var User $user */
        $user = Auth::user();
        $notifikasi = $user->notifikasis()
            ->unread()
            ->latest()
            ->get();

        return response()->json([
            'count' => $notifikasi->count(),
            'notifikasi' => $notifikasi->map(function($n) {
                $tipeInfo = $n->getTipeInfo();
                return [
                    'id' => $n->id,
                    'tipe' => $n->tipe,
                    'pesan' => $n->pesan,
                    'tipeInfo' => $tipeInfo,
                    'created_at' => $n->created_at->format('d/m/Y H:i'),
                    'transaksi_id' => $n->id_transaksi,
                ];
            })
        ]);
    }

    /**
     * Mark notifikasi as read
     */
    public function markAsRead($id)
    {
        /** @var User $user */
        $user = Auth::user();
        $notifikasi = $user->notifikasis()->find($id);

        if ($notifikasi) {
            $notifikasi->markAsRead();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Mark all notifikasi as read
     */
    public function markAllAsRead()
    {
        /** @var User $user */
        $user = Auth::user();
        $user->notifikasis()
            ->unread()
            ->update(['status' => 'read', 'dibaca_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete notifikasi
     */
    public function delete($id)
    {
        /** @var User $user */
        $user = Auth::user();
        $notifikasi = $user->notifikasis()->find($id);

        if ($notifikasi) {
            $notifikasi->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Mark notification as read and redirect to the related resource.
     */
    public function open($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $notifikasi = $user->notifikasis()->find($id);

        if (!$notifikasi) {
            return redirect()->route('admin.notification.index')->with('error', 'Notifikasi tidak ditemukan.');
        }

        if ($notifikasi->status === 'unread') {
            $notifikasi->markAsRead();
        }

        // If notification is linked to a transaksi, redirect to kasir transaksi page
        if ($notifikasi->transaksi) {
            return redirect()->route('kasir.transaksi.show', $notifikasi->transaksi->id);
        }

        // Fallback to notification index
        return redirect()->route('admin.notification.index');
    }

    /**
     * Buat notifikasi belum bayar otomatis
     */
    public static function createBelumBayarNotification($transaksi)
    {
        // Cek apakah notifikasi sudah ada
        $existing = Notifikasi::where('id_transaksi', $transaksi->id)
            ->where('tipe', 'belum_bayar')
            ->first();

        if (!$existing) {
            Notifikasi::create([
                'tipe' => 'belum_bayar',
                'pesan' => "Transaksi {$transaksi->kode_invoice} belum dibayar. Mohon segera melakukan pembayaran.",
                'status' => 'unread',
                'id_transaksi' => $transaksi->id,
                'id_member' => $transaksi->id_member,
                'id_user' => $transaksi->id_user,
            ]);
        }
    }

    /**
     * Buat notifikasi batas waktu
     */
    public static function createBatasWaktuNotification($transaksi)
    {
        // Cek apakah notifikasi sudah ada
        $existing = Notifikasi::where('id_transaksi', $transaksi->id)
            ->where('tipe', 'batas_waktu')
            ->first();

        if (!$existing && $transaksi->batas_waktu) {
            Notifikasi::create([
                'tipe' => 'batas_waktu',
                'pesan' => "Batas waktu pengambilan transaksi {$transaksi->kode_invoice} adalah {$transaksi->batas_waktu}. Segera ambil barang Anda!",
                'status' => 'unread',
                'id_transaksi' => $transaksi->id,
                'id_member' => $transaksi->id_member,
                'id_user' => $transaksi->id_user,
            ]);
        }
    }

    /**
     * Get notifikasi dengan filter
     */
    public function filter(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $query = $user->notifikasis();

        if ($request->tipe) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $notifikasi = $query->latest()->paginate(15);

        return view('admin.notification.index', compact('notifikasi'));
    }
}
