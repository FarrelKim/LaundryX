<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Member;
use App\Exports\TransaksiExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        $query = Transaksi::with('member', 'user', 'detailTransaksis.paket', 'outlet');

        // Filter by outlet if kasir
        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        }

        // Filter by date range
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tgl', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tgl', '<=', $request->tanggal_sampai);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('dibayar')) {
            $query->where('dibayar', $request->dibayar);
        }

        // Filter by member
        if ($request->filled('id_member')) {
            $query->where('id_member', $request->id_member);
        }

        $transaksis = $query->latest()->paginate(20);

        // Calculate summary
        $totalTransaksi = $query->count();
        $totalOmzet = $query->clone()->with('detailTransaksis.paket')->get()
            ->sum(function($t) {
                return $t->detailTransaksis->sum(function($d) {
                    return $d->paket->harga * $d->qty;
                });
            });

        $totalBayar = $query->clone()->where('dibayar', 'yes')->with('detailTransaksis.paket')->get()
            ->sum(function($t) {
                return $t->detailTransaksis->sum(function($d) {
                    return $d->paket->harga * $d->qty;
                });
            });

        $totalBelumBayar = $totalOmzet - $totalBayar;

        $members = Member::all();
        $statuses = [
            'menunggu' => 'Menunggu',
            'dalam_antrian' => 'Dalam Antrian',
            'sedang_diproses' => 'Sedang Diproses',
            'siap_ambil' => 'Siap Ambil',
            'diambil' => 'Diambil'
        ];

        return view('kasir.laporan.index', compact(
            'transaksis',
            'totalTransaksi',
            'totalOmzet',
            'totalBayar',
            'totalBelumBayar',
            'members',
            'statuses'
        ));
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        $query = Transaksi::with('member', 'user', 'detailTransaksis.paket', 'outlet');

        // Filter by outlet if kasir
        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        }

        // Apply same filters
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tgl', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tgl', '<=', $request->tanggal_sampai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dibayar')) {
            $query->where('dibayar', $request->dibayar);
        }
        if ($request->filled('id_member')) {
            $query->where('id_member', $request->id_member);
        }

        $transaksis = $query->latest()->get();

        return Excel::download(
            new \App\Exports\TransaksiExport($transaksis),
            'laporan-transaksi-' . date('Y-m-d-His') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        $query = Transaksi::with('member', 'user', 'detailTransaksis.paket', 'outlet');

        // Filter by outlet if kasir
        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        }

        // Apply same filters
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tgl', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tgl', '<=', $request->tanggal_sampai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dibayar')) {
            $query->where('dibayar', $request->dibayar);
        }
        if ($request->filled('id_member')) {
            $query->where('id_member', $request->id_member);
        }

        $transaksis = $query->latest()->get();

        // Calculate summary
        $totalTransaksi = $transaksis->count();
        $totalOmzet = $transaksis->sum(function($t) {
            return $t->detailTransaksis->sum(function($d) {
                return $d->paket->harga * $d->qty;
            });
        });

        $totalBayar = $transaksis->where('dibayar', 'yes')->sum(function($t) {
            return $t->detailTransaksis->sum(function($d) {
                return $d->paket->harga * $d->qty;
            });
        });

        $pdf = Pdf::loadView('kasir.laporan.pdf', compact('transaksis', 'totalTransaksi', 'totalOmzet', 'totalBayar'));
        return $pdf->download('laporan-transaksi-' . date('Y-m-d-His') . '.pdf');
    }
}
