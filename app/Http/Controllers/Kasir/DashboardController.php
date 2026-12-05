<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        // Determine outlet filter
        $outletIds = $isAdmin ? null : $user->id_outlet;
        
        // Transaksi hari ini
        $transaksiHariIni = Transaksi::when($outletIds, function($q) use ($outletIds) {
            return $q->where('id_outlet', $outletIds);
        })->whereDate('tgl', today())
            ->count();

        // Transaksi dalam proses (antrian)
        $transaksiProses = Transaksi::when($outletIds, function($q) use ($outletIds) {
            return $q->where('id_outlet', $outletIds);
        })->whereIn('status', ['menunggu', 'dalam_antrian', 'sedang_diproses'])
            ->count();

        // Transaksi selesai hari ini
        $transaksiSelesai = Transaksi::when($outletIds, function($q) use ($outletIds) {
            return $q->where('id_outlet', $outletIds);
        })->whereIn('status', ['siap_ambil', 'diambil'])
            ->whereDate('tgl', today())
            ->count();

        // Total pendapatan hari ini (yang sudah dibayar)
        $totalPendapatan = DB::table('tb_transaksi')
            ->join('tb_detail_transaksi', 'tb_transaksi.id', '=', 'tb_detail_transaksi.id_transaksi')
            ->join('tb_paket', 'tb_detail_transaksi.id_paket', '=', 'tb_paket.id')
            ->when($outletIds, function($q) use ($outletIds) {
                return $q->where('tb_transaksi.id_outlet', $outletIds);
            })
            ->where('tb_transaksi.dibayar', 'yes')
            ->whereDate('tb_transaksi.tgl', today())
            ->selectRaw('SUM(tb_detail_transaksi.qty * tb_paket.harga) as total')
            ->value('total') ?? 0;

        // Antrian (transaksi yang menunggu atau proses)
        $antrian = Transaksi::when($outletIds, function($q) use ($outletIds) {
            return $q->where('id_outlet', $outletIds);
        })->whereIn('status', ['menunggu', 'dalam_antrian', 'sedang_diproses'])
            ->with('member', 'outlet')
            ->orderBy('tgl', 'asc')
            ->get();

        // Transaksi terbaru
        $transaksiTerbaru = Transaksi::when($outletIds, function($q) use ($outletIds) {
            return $q->where('id_outlet', $outletIds);
        })->with('member', 'user', 'outlet')
            ->orderBy('tgl', 'desc')
            ->take(5)
            ->get();

        // Pesanan order online dengan bukti pembayaran yang belum diverifikasi
        $pesananDenganBukti = \App\Models\OrderOnline::whereNotNull('bukti_pembayaran')
            ->where('status_pembayaran', '!=', 'lunas')
            ->when($outletIds, function($q) use ($outletIds) {
                return $q->where('id_outlet', $outletIds);
            })
            ->with(['member', 'details', 'transaksi' => function($q) {
                $q->where('dibayar', '!=', 'yes');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kasir.dashboard', compact(
            'transaksiHariIni',
            'transaksiProses',
            'transaksiSelesai',
            'totalPendapatan',
            'antrian',
            'transaksiTerbaru',
            'pesananDenganBukti',
            'isAdmin'
        ));
    }
}
