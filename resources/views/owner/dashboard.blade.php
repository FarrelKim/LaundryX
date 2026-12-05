@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h1>
            <i class="fas fa-chart-line me-2"></i>Dashboard Owner
        </h1>
    </div>

    <!-- Top Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-file-invoice me-2"></i>Total Transaksi
                            </h6>
                            <h3 class="mb-0 text-primary fw-bold">{{ $totalTransaksi }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-calendar-day me-2"></i>Hari Ini
                            </h6>
                            <h3 class="mb-0 text-info fw-bold">{{ $transaksiHariIni }}</h3>
                        </div>
                        <div class="text-info" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-check-circle me-2"></i>Selesai
                            </h6>
                            <h3 class="mb-0 text-success fw-bold">{{ $transaksiSelesai }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-exclamation-circle me-2"></i>Belum Bayar
                            </h6>
                            <h3 class="mb-0 text-danger fw-bold" style="font-size: 1.2rem;">
                                Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="text-danger" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-money-bill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-coins me-2"></i>Total Pendapatan
                    </h5>
                    <p class="text-success fw-bold" style="font-size: 2.5rem; margin: 0;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row mb-4">
        <!-- Pendapatan Bulanan Chart -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-chart-line me-2"></i>Pendapatan 12 Bulan Terakhir
                    </h5>
                    <canvas id="chartPendapatanBulan" height="80"></canvas>
                </div>
            </div>
        </div>
        <!-- Transaksi Harian Chart -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-calendar me-2"></i>Transaksi 7 Hari Terakhir
                    </h5>
                    <canvas id="chartTransaksiHarian" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row mb-4">
        <!-- Top Outlets Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-store me-2"></i>Pendapatan per Outlet (Bulan Ini)
                    </h5>
                    <canvas id="chartTopOutlets" height="60"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Transaksi Terbaru
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th style="width: 15%">No Invoice</th>
                            <th>Member</th>
                            <th>Kasir</th>
                            <th style="width: 12%">Status</th>
                            <th style="width: 12%">Pembayaran</th>
                            <th style="width: 15%">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $transaksi)
                        <tr>
                            <td>
                                <strong>{{ $transaksi->kode_invoice }}</strong>
                            </td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>{{ $transaksi->user->nama }}</td>
                            <td>
                                @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                                <span class="badge bg-{{ $statusInfo['color'] ?? 'info' }}">
                                    {{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaksi->dibayar === 'yes' ? 'success' : 'danger' }}">
                                    {{ $transaksi->dibayar === 'yes' ? '✓ Lunas' : '✗ Belum Bayar' }}
                                </span>
                            </td>
                            <td>{{ $transaksi->tgl->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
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
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
    // Colors
    const colors = {
        primary: '#5e72e4',
        success: '#2dce89',
        danger: '#f5365c',
        warning: '#fb6340',
        info: '#11cdef',
        light: '#f7fafc',
        dark: '#32325d'
    };

    // Pendapatan Bulanan Chart
    const ctxPendapatan = document.getElementById('chartPendapatanBulan').getContext('2d');
    const chartPendapatan = new Chart(ctxPendapatan, {
        type: 'line',
        data: {
            labels: @json($chartPendapatanBulan['labels']),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartPendapatanBulan['data']),
                borderColor: colors.success,
                backgroundColor: 'rgba(45, 206, 137, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: colors.success,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { size: 12, weight: 'bold' },
                        color: colors.dark,
                        padding: 15
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value / 1000000) + 'M';
                        },
                        color: colors.dark
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: colors.dark
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Transaksi Harian Chart
    const ctxHarian = document.getElementById('chartTransaksiHarian').getContext('2d');
    const chartHarian = new Chart(ctxHarian, {
        type: 'bar',
        data: {
            labels: @json($chartTransaksiHarian['labels']),
            datasets: [{
                label: 'Jumlah Transaksi',
                data: @json($chartTransaksiHarian['data']),
                backgroundColor: colors.info,
                borderRadius: 4,
                borderSkipped: false
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { size: 11, weight: 'bold' },
                        color: colors.dark,
                        padding: 15
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: colors.dark
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y: {
                    ticks: {
                        color: colors.dark,
                        font: { size: 11 }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Top Outlets Chart
    const ctxOutlets = document.getElementById('chartTopOutlets').getContext('2d');
    const chartOutlets = new Chart(ctxOutlets, {
        type: 'bar',
        data: {
            labels: @json($chartTopOutlets['labels']),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartTopOutlets['data']),
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.danger,
                    colors.info,
                    '#6f42c1'
                ],
                borderRadius: 4,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { size: 12, weight: 'bold' },
                        color: colors.dark,
                        padding: 15
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value / 1000000) + 'M';
                        },
                        color: colors.dark
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: colors.dark
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endsection
