@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1>
            <i class="fas fa-chart-bar me-2"></i>Laporan Transaksi
        </h1>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <i class="fas fa-filter me-2"></i>Filter Laporan
            </h5>
            <form method="GET" action="{{ route('kasir.laporan.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pembayaran</label>
                    <select name="dibayar" class="form-select">
                        <option value="">Semua</option>
                        <option value="yes" {{ request('dibayar') === 'yes' ? 'selected' : '' }}>Lunas</option>
                        <option value="no" {{ request('dibayar') === 'no' ? 'selected' : '' }}>Belum Bayar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Member</label>
                    <select name="id_member" class="form-select">
                        <option value="">Semua Member</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ request('id_member') == $member->id ? 'selected' : '' }}>
                                {{ $member->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <a href="{{ route('kasir.laporan.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-redo me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">
                        <i class="fas fa-receipt me-2"></i>Total Transaksi
                    </p>
                    <h3 class="mb-0 text-primary fw-bold">{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">
                        <i class="fas fa-coins me-2"></i>Total Omzet
                    </p>
                    <h3 class="mb-0 text-success fw-bold">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">
                        <i class="fas fa-check-circle me-2"></i>Sudah Bayar
                    </p>
                    <h3 class="mb-0 text-info fw-bold">
                        Rp {{ number_format($totalBayar, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">
                        <i class="fas fa-exclamation-circle me-2"></i>Belum Bayar
                    </p>
                    <h3 class="mb-0 text-danger fw-bold">
                        Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="mb-4">
        <form method="GET" action="{{ route('kasir.laporan.export-excel') }}" style="display: inline;">
            @foreach(request()->query() as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="btn btn-success">
                <i class="fas fa-file-excel me-2"></i>Export Excel
            </button>
        </form>
        <form method="GET" action="{{ route('kasir.laporan.export-pdf') }}" style="display: inline;">
            @foreach(request()->query() as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Data Transaksi
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0 table-sm">
                    <thead>
                        <tr>
                            <th style="width: 12%">No Invoice</th>
                            <th style="width: 12%">Tanggal</th>
                            <th>Member</th>
                            <th style="width: 12%">Status</th>
                            <th style="width: 12%">Total</th>
                            <th style="width: 10%">Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr>
                            <td>
                                <strong>{{ $transaksi->kode_invoice }}</strong>
                            </td>
                            <td>{{ $transaksi->tgl->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>
                                @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                                <span class="badge bg-{{ $statusInfo['color'] ?? 'info' }}">
                                    {{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-success">
                                    Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) - ($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) * ($transaksi->diskon / 100)) + $transaksi->biaya_tambahan + $transaksi->pajak, 0, ',', '.') }}
                                </strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaksi->dibayar === 'yes' ? 'success' : 'danger' }}">
                                    {{ $transaksi->dibayar === 'yes' ? '✓ Lunas' : '✗ Belum' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transaksis->hasPages())
        <div class="card-footer bg-light">
            {{ $transaksis->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
