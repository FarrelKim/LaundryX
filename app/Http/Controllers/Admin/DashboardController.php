<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\Transaksi;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Stats
        $totalOutlet = Outlet::count();
        $totalMember = Member::count();
        $totalUser = User::count();
        $totalTransaksi = Transaksi::count();

        // Today Stats
        $transaksiHariIni = Transaksi::whereDate('tgl', today())->count();
        
        // Revenue
        $totalPendapatan = Transaksi::where('dibayar', 'yes')
            ->with('detailTransaksis.paket')
            ->get()
            ->sum(function ($transaksi) {
                return $transaksi->detailTransaksis->sum(function ($detail) {
                    return $detail->paket->harga * $detail->qty;
                });
            });

        $pendapatanHariIni = Transaksi::where('dibayar', 'yes')
            ->whereDate('tgl', today())
            ->with('detailTransaksis.paket')
            ->get()
            ->sum(function ($transaksi) {
                return $transaksi->detailTransaksis->sum(function ($detail) {
                    return $detail->paket->harga * $detail->qty;
                });
            });

        $totalBelumBayar = Transaksi::where('dibayar', '!=', 'yes')
            ->with('detailTransaksis.paket')
            ->get()
            ->sum(function ($transaksi) {
                return $transaksi->detailTransaksis->sum(function ($detail) {
                    return $detail->paket->harga * $detail->qty;
                });
            });

        // Recent Transactions
        $transaksiTerbaru = Transaksi::with('member', 'outlet', 'user')
            ->latest()
            ->take(5)
            ->get();

        // Outlet Performance (this month)
        $outletPerformance = $this->getOutletPerformance();

        // Top Members by poin
        $topMembers = Member::orderBy('poin', 'desc')
            ->take(5)
            ->get();

        // Top Kasir by transaksi
        $topKasir = $this->getTopKasir();

        // Revenue Chart (7 hari)
        $revenueChart = $this->getRevenueChart();

        // Belum bayar transactions
        $transaksiBlmBayar = Transaksi::where('dibayar', '!=', 'yes')
            ->with('member')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOutlet',
            'totalMember',
            'totalUser',
            'totalTransaksi',
            'transaksiHariIni',
            'totalPendapatan',
            'pendapatanHariIni',
            'totalBelumBayar',
            'transaksiTerbaru',
            'outletPerformance',
            'topMembers',
            'topKasir',
            'revenueChart',
            'transaksiBlmBayar'
        ));
    }

    private function getOutletPerformance()
    {
        $outlets = Outlet::all();
        $data = [];

        foreach ($outlets as $outlet) {
            $transaksi = Transaksi::where('id_outlet', $outlet->id)
                ->where('dibayar', 'yes')
                ->whereYear('tgl', Carbon::now()->year)
                ->whereMonth('tgl', Carbon::now()->month)
                ->with('detailTransaksis.paket')
                ->get();

            $revenue = $transaksi->sum(function($t) {
                return $t->detailTransaksis->sum(function($d) {
                    return $d->paket->harga * $d->qty;
                });
            });

            $data[] = [
                'outlet' => $outlet,
                'revenue' => $revenue,
                'transaksi_count' => Transaksi::where('id_outlet', $outlet->id)
                    ->whereYear('tgl', Carbon::now()->year)
                    ->whereMonth('tgl', Carbon::now()->month)
                    ->count()
            ];
        }

        // Sort by revenue descending
        usort($data, function($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });

        return $data;
    }

    private function getTopKasir()
    {
        $kasirs = User::where('role', 'kasir')->get();
        $data = [];

        foreach ($kasirs as $kasir) {
            $transaksi = Transaksi::where('id_user', $kasir->id)
                ->where('dibayar', 'yes')
                ->whereYear('tgl', Carbon::now()->year)
                ->whereMonth('tgl', Carbon::now()->month)
                ->with('detailTransaksis.paket')
                ->get();

            $revenue = $transaksi->sum(function($t) {
                return $t->detailTransaksis->sum(function($d) {
                    return $d->paket->harga * $d->qty;
                });
            });

            $data[] = [
                'kasir' => $kasir,
                'revenue' => $revenue,
                'transaksi_count' => $transaksi->count()
            ];
        }

        // Sort by revenue descending
        usort($data, function($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });

        return array_slice($data, 0, 5);
    }

    private function getRevenueChart()
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D');

            $revenue = Transaksi::where('dibayar', 'yes')
                ->whereDate('tgl', $date->toDateString())
                ->with('detailTransaksis.paket')
                ->get()
                ->sum(function($t) {
                    return $t->detailTransaksis->sum(function($d) {
                        return $d->paket->harga * $d->qty;
                    });
                });

            $data[] = (int)$revenue;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
