<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Outlet;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';

        // For admin: get all data. For owner: get only their outlet
        $outletFilter = $isAdmin ? null : $user->id_outlet;

        $query = Transaksi::when($outletFilter, function($q) use ($outletFilter) {
            return $q->where('id_outlet', $outletFilter);
        });

        $totalTransaksi = (clone $query)->count();
        
        $transaksiHariIni = (clone $query)->whereDate('tgl', today())->count();

        $transaksiSelesai = (clone $query)->where('status', 'selesai')->count();

        $totalPendapatan = (clone $query)->where('dibayar', 'yes')
            ->with('detailTransaksis.paket')
            ->get()
            ->sum(function ($transaksi) {
                return $transaksi->detailTransaksis->sum(function ($detail) {
                    return $detail->paket->harga * $detail->qty;
                });
            });

        $totalBelumBayar = (clone $query)->where('dibayar', '!=', 'yes')
            ->with('detailTransaksis.paket')
            ->get()
            ->sum(function ($transaksi) {
                return $transaksi->detailTransaksis->sum(function ($detail) {
                    return $detail->paket->harga * $detail->qty;
                });
            });

        $transaksiTerbaru = (clone $query)->with('member', 'user', 'outlet')
            ->latest()
            ->take(5)
            ->get();

        // Chart Data: Pendapatan Bulanan (12 bulan terakhir)
        $chartPendapatanBulan = $this->getPendapatanBulanan($outletFilter);

        // Chart Data: Transaksi 7 hari terakhir
        $chartTransaksiHarian = $this->getTransaksiHarian($outletFilter);

        // Chart Data: Top Outlets
        $chartTopOutlets = $isAdmin ? $this->getTopOutlets() : null;

        return view('owner.dashboard', compact(
            'totalTransaksi',
            'transaksiHariIni',
            'transaksiSelesai',
            'totalPendapatan',
            'totalBelumBayar',
            'transaksiTerbaru',
            'chartPendapatanBulan',
            'chartTransaksiHarian',
            'chartTopOutlets',
            'isAdmin'
        ));
    }

    private function getPendapatanBulanan($idOutlet)
    {
        $data = [];
        $labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $query = Transaksi::where('dibayar', 'yes')
                ->whereYear('tgl', $date->year)
                ->whereMonth('tgl', $date->month)
                ->with('detailTransaksis.paket');

            if ($idOutlet) {
                $query->where('id_outlet', $idOutlet);
            }

            $pendapatan = $query->get()
                ->sum(function ($transaksi) {
                    return $transaksi->detailTransaksis->sum(function ($detail) {
                        return $detail->paket->harga * $detail->qty;
                    });
                });

            $data[] = (int)$pendapatan;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getTransaksiHarian($idOutlet)
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D, d M');

            $query = Transaksi::whereDate('tgl', $date->toDateString());

            if ($idOutlet) {
                $query->where('id_outlet', $idOutlet);
            }

            $count = $query->count();

            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getTopOutlets()
    {
        $outlets = Outlet::all();
        $labels = [];
        $data = [];

        foreach ($outlets as $outlet) {
            $labels[] = $outlet->nama;

            $pendapatan = Transaksi::where('id_outlet', $outlet->id)
                ->where('dibayar', 'yes')
                ->whereYear('tgl', Carbon::now()->year)
                ->whereMonth('tgl', Carbon::now()->month)
                ->with('detailTransaksis.paket')
                ->get()
                ->sum(function ($transaksi) {
                    return $transaksi->detailTransaksis->sum(function ($detail) {
                        return $detail->paket->harga * $detail->qty;
                    });
                });

            $data[] = (int)$pendapatan;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
