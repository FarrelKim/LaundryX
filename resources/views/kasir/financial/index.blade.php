@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">
        <i class="fas fa-file-invoice-dollar me-2"></i>Laporan Keuangan
    </h1>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" name="q" class="form-control" placeholder="Invoice / Nama member" value="{{ request('q') }}">
                </div>
                @if($isAdmin)
                <div class="col-md-3">
                    <label class="form-label">Outlet</label>
                    <select name="id_outlet" class="form-select">
                        <option value="">Semua Outlet</option>
                        @foreach(\App\Models\Outlet::all() as $outlet)
                            <option value="{{ $outlet->id }}" {{ request('id_outlet') == $outlet->id ? 'selected' : '' }}>
                                {{ $outlet->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                                <a href="{{ route('kasir.financial.exportExcel', array_merge(['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')], request('id_outlet') ? ['id_outlet' => request('id_outlet')] : [], request('q') ? ['q' => request('q')] : [])) }}"
                           class="btn btn-success">
                            <i class="fas fa-file-excel me-2"></i>Export Excel
                        </a>
                                <a href="{{ route('kasir.financial.exportPdf', array_merge(['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')], request('id_outlet') ? ['id_outlet' => request('id_outlet')] : [], request('q') ? ['q' => request('q')] : [])) }}"
                           class="btn btn-danger">
                            <i class="fas fa-file-pdf me-2"></i>Export PDF
                        </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-receipt me-2"></i>Total Transaksi
                    </h6>
                    <h3 class="mb-0 text-primary">{{ $summary['total_transaksi'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-coins me-2"></i>Total Omzet
                    </h6>
                    <h4 class="mb-0 text-success">Rp {{ number_format($summary['total_omzet'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-percentage me-2"></i>Total Diskon
                    </h6>
                    <h4 class="mb-0 text-warning">- Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-check-circle me-2"></i>Net Profit
                    </h6>
                    <h3 class="mb-0 text-success fw-bold">Rp {{ number_format($summary['total_net_profit'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-percent me-2"></i>Total Pajak
                    </h6>
                    <h5 class="mb-0">Rp {{ number_format($summary['total_pajak'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-plus-circle me-2"></i>Biaya Tambahan
                    </h6>
                    <h5 class="mb-0">Rp {{ number_format($summary['total_biaya_tambahan'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-percentage me-2"></i>Rata-rata Diskon
                    </h6>
                    <h5 class="mb-0">
                        @if($summary['total_transaksi'] > 0)
                            {{ number_format(($summary['total_diskon'] / $summary['total_omzet']) * 100, 2) }}%
                        @else
                            0%
                        @endif
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-chart-line me-2"></i>Avg Transaksi
                    </h6>
                    <h5 class="mb-0">
                        Rp {{ number_format($summary['total_transaksi'] > 0 ? $summary['total_omzet'] / $summary['total_transaksi'] : 0, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Breakdown -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-calendar me-2"></i>Ringkasan Harian
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Transaksi</th>
                            <th>Omzet</th>
                            <th>Diskon</th>
                            <th>Pajak</th>
                            <th>Biaya</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyBreakdown as $day)
                        <tr>
                            <td><strong>{{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}</strong></td>
                            <td>{{ $day['count'] }} transaksi</td>
                            <td>Rp {{ number_format($day['omzet'], 0, ',', '.') }}</td>
                            <td class="text-warning">- Rp {{ number_format($day['diskon'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($day['pajak'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($day['biaya'], 0, ',', '.') }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($day['total'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Transaction Detail Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Detail Transaksi
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th style="width: 12%">Invoice</th>
                            <th>Member</th>
                            <th style="width: 10%">Tanggal</th>
                            <th style="width: 10%">Omzet</th>
                            <th style="width: 10%">Diskon</th>
                            <th style="width: 10%">Pajak</th>
                            <th style="width: 10%">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr>
                            <td><strong>{{ $transaksi->kode_invoice }}</strong></td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>{{ $transaksi->tgl->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }), 0, ',', '.') }}</td>
                            <td class="text-warning">{{ $transaksi->diskon }}%</td>
                            <td>{{ $transaksi->pajak }}%</td>
                            <td class="text-success fw-bold">
                                @php
                                    $subtotal = $transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; });
                                    $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
                                    $subtotalAfterDiskon = $subtotal - $diskonAmount;
                                    $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
                                    $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;
                                @endphp
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
