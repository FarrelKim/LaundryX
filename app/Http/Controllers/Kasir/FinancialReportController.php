<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Exports\FinancialReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    /**
     * Display financial report
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Base query - only paid transactions
        $query = Transaksi::where('dibayar', 'yes')
            ->whereBetween('tgl', [$startDate, $endDate])
            ->with('detailTransaksis.paket', 'member', 'outlet');
        // Filter by outlet
        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        } elseif ($request->filled('id_outlet')) {
            $query->where('id_outlet', $request->id_outlet);
        }

        // Search by invoice or member name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('kode_invoice', 'like', "%{$q}%")
                    ->orWhereHas('member', function($m) use ($q) {
                        $m->where('nama', 'like', "%{$q}%");
                    });
            });
        }

        $transaksis = $query->get();

        // Calculate summary
        $summary = $this->calculateSummary($transaksis);

        // Get daily breakdown
        $dailyBreakdown = $this->getDailyBreakdown($transaksis);

        // Get by status breakdown
        $byStatus = $this->getByStatus($transaksis);

        return view('kasir.financial.index', compact(
            'summary',
            'dailyBreakdown',
            'byStatus',
            'transaksis',
            'startDate',
            'endDate',
            'isAdmin'
        ));
    }

    /**
     * Export financial report to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Transaksi::where('dibayar', 'yes')
            ->whereBetween('tgl', [$startDate, $endDate])
            ->with('detailTransaksis.paket', 'member');

        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        } elseif ($request->filled('id_outlet')) {
            $query->where('id_outlet', $request->id_outlet);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('kode_invoice', 'like', "%{$q}%")
                    ->orWhereHas('member', function($m) use ($q) {
                        $m->where('nama', 'like', "%{$q}%");
                    });
            });
        }

        $transaksis = $query->get();
        $summary = $this->calculateSummary($transaksis);

        // Create excel using library
        return Excel::download(new FinancialReportExport($transaksis, $summary), 
            'laporan-keuangan-' . $startDate->format('Y-m-d') . '-' . $endDate->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export financial report to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Transaksi::where('dibayar', 'yes')
            ->whereBetween('tgl', [$startDate, $endDate])
            ->with('detailTransaksis.paket', 'member', 'outlet')
            ->orderBy('tgl', 'desc');

        if (!$isAdmin) {
            $query->where('id_outlet', $user->id_outlet);
        } elseif ($request->filled('id_outlet')) {
            $query->where('id_outlet', $request->id_outlet);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('kode_invoice', 'like', "%{$q}%")
                    ->orWhereHas('member', function($m) use ($q) {
                        $m->where('nama', 'like', "%{$q}%");
                    });
            });
        }

        $transaksis = $query->get();
        $summary = $this->calculateSummary($transaksis);
        $dailyBreakdown = $this->getDailyBreakdown($transaksis);

        $pdf = Pdf::loadView('kasir.financial.pdf', [
            'transaksis' => $transaksis,
            'summary' => $summary,
            'dailyBreakdown' => $dailyBreakdown,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'outlet' => $isAdmin ? null : $user->outlet,
        ])
        ->setPaper('a4')
        ->setOptions(['defaultFont' => 'sans-serif']);

        return $pdf->download('laporan-keuangan-' . $startDate->format('Y-m-d') . '-' . $endDate->format('Y-m-d') . '.pdf');
    }

    /**
     * Calculate summary totals
     */
    private function calculateSummary($transaksis)
    {
        $summary = [
            'total_transaksi' => count($transaksis),
            'total_omzet' => 0,
            'total_diskon' => 0,
            'total_pajak' => 0,
            'total_biaya_tambahan' => 0,
            'total_net_profit' => 0,
        ];

        foreach ($transaksis as $transaksi) {
            $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                return $detail->paket->harga * $detail->qty;
            });

            $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
            $subtotalAfterDiskon = $subtotal - $diskonAmount;
            $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
            $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;

            $summary['total_omzet'] += $subtotal;
            $summary['total_diskon'] += $diskonAmount;
            $summary['total_pajak'] += $pajakAmount;
            $summary['total_biaya_tambahan'] += $transaksi->biaya_tambahan;
            $summary['total_net_profit'] += ($total - $pajakAmount);
        }

        return $summary;
    }

    /**
     * Get daily breakdown
     */
    private function getDailyBreakdown($transaksis)
    {
        $daily = [];

        foreach ($transaksis as $transaksi) {
            $date = $transaksi->tgl->format('Y-m-d');

            if (!isset($daily[$date])) {
                $daily[$date] = [
                    'date' => $date,
                    'count' => 0,
                    'omzet' => 0,
                    'diskon' => 0,
                    'pajak' => 0,
                    'biaya' => 0,
                    'total' => 0,
                ];
            }

            $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                return $detail->paket->harga * $detail->qty;
            });

            $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
            $subtotalAfterDiskon = $subtotal - $diskonAmount;
            $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
            $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;

            $daily[$date]['count']++;
            $daily[$date]['omzet'] += $subtotal;
            $daily[$date]['diskon'] += $diskonAmount;
            $daily[$date]['pajak'] += $pajakAmount;
            $daily[$date]['biaya'] += $transaksi->biaya_tambahan;
            $daily[$date]['total'] += $total;
        }

        return collect($daily)->sortKeys();
    }

    /**
     * Get breakdown by status
     */
    private function getByStatus($transaksis)
    {
        $byStatus = [
            'menunggu' => ['count' => 0, 'amount' => 0],
            'dalam_antrian' => ['count' => 0, 'amount' => 0],
            'sedang_diproses' => ['count' => 0, 'amount' => 0],
            'siap_ambil' => ['count' => 0, 'amount' => 0],
            'diambil' => ['count' => 0, 'amount' => 0],
        ];

        foreach ($transaksis as $transaksi) {
            $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                return $detail->paket->harga * $detail->qty;
            });

            $byStatus[$transaksi->status]['count']++;
            $byStatus[$transaksi->status]['amount'] += $subtotal;
        }

        return $byStatus;
    }
}
