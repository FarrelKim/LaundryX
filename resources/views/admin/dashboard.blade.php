@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Dashboard Overview</h2>
            <p class="text-muted small">Selamat datang kembali, berikut ringkasan performa bisnis Anda.</p>
        </div>
        <div class="d-none d-md-block">
            <span class="badge bg-white text-dark shadow-sm p-2 px-3 border">
                <i class="fas fa-calendar-alt text-primary me-2"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @php
            $stats = [
                ['label' => 'Total Outlet', 'value' => $totalOutlet, 'icon' => 'fa-store', 'color' => 'primary', 'bg' => 'blue'],
                ['label' => 'Total Member', 'value' => $totalMember, 'icon' => 'fa-users', 'color' => 'success', 'bg' => 'green'],
                ['label' => 'Transaksi Hari Ini', 'value' => $transaksiHariIni, 'icon' => 'fa-receipt', 'color' => 'info', 'bg' => 'cyan'],
                ['label' => 'Belum Bayar', 'value' => 'Rp ' . number_format($totalBelumBayar, 0, ',', '.'), 'icon' => 'fa-exclamation-circle', 'color' => 'danger', 'bg' => 'red'],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase fw-bold text-muted small mb-1">{{ $stat['label'] }}</p>
                            <h3 class="fw-bold mb-0">{{ $stat['value'] }}</h3>
                        </div>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }} fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Trend Pendapatan (7 Hari)</h5>
                    <div class="btn-group" role="group">
                        <a href="#" class="btn btn-sm btn-primary" title="Export PDF" onclick="alert('Export PDF belum tersedia')">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </a>
                        <a href="#" class="btn btn-sm btn-success" title="Export Excel" onclick="alert('Export Excel belum tersedia')">
                            <i class="fas fa-file-excel me-1"></i>Excel
                        </a>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="height: 300px;">
                        <canvas id="chartRevenue"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white position-relative overflow-hidden">
                <div class="position-absolute translate-middle-y end-0 opacity-25" style="top: 20%; right: -30px;">
                    <i class="fas fa-coins" style="font-size: 8rem; color: rgba(255,255,255,0.15);"></i>
                </div>
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase fw-bold text-white-50 small mb-1">Total Pendapatan</p>
                            <h3 class="fw-bold mb-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                            <div class="text-white-50 small">Pendapatan Hari Ini: <strong class="text-white">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</strong></div>
                        </div>
                        <div class="text-white opacity-25" style="font-size:3rem;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Performa Outlet</h5>
                    <a href="{{ route('admin.outlet.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                        <i class="fas fa-external-link-alt me-1"></i>Kelola
                    </a>
                </div>
                <div class="card-body px-0">
                    <div class="list-group list-group-flush">
                        @forelse($outletPerformance as $item)
                        <div class="list-group-item border-0 px-4 py-3 d-flex align-items-center hover-bg-light">
                            <div class="shrink-0 me-3">
                                <div class="bg-primary-subtle text-primary rounded-3 p-2 fw-bold small">
                                    {{ strtoupper(substr($item['outlet']->nama, 0, 2)) }}
                                </div>
                            </div>
                            <div class="grow">
                                <h6 class="mb-0 fw-bold">{{ $item['outlet']->nama }}</h6>
                                <small class="text-muted">{{ $item['transaksi_count'] }} Transaksi</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-success">Rp {{ number_format($item['revenue'] / 1000, 0) }}k</span>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-muted py-4">Data tidak tersedia</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Loyalty Members</h5>
                    <a href="{{ route('admin.member.index') }}" class="btn btn-sm btn-outline-success rounded-pill">
                        <i class="fas fa-external-link-alt me-1"></i>Kelola
                    </a>
                </div>
                <div class="card-body px-4">
                    @forelse($topMembers as $member)
                        @php $tierInfo = $member->getTierInfo(); @endphp
                        <div class="d-flex align-items-center mb-4">
                            <div class="grow">
                                <h6 class="mb-1 fw-bold">{{ $member->nama }}</h6>
                                <span class="badge rounded-pill bg-info-subtle text-info px-3" style="font-size: 0.7rem;">
                                    {{ $tierInfo['icon'] }} {{ $tierInfo['label'] }}
                                </span>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-warning">{{ number_format($member->poin) }}</h6>
                                <small class="text-muted">Poin</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">Belum ada member</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Perlu Perhatian</h5>
                    <a href="{{ route('admin.member.index') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="fas fa-list me-1"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body px-4">
                    @forelse($transaksiBlmBayar as $transaksi)
                        <div class="p-3 mb-3 bg-danger bg-opacity-10 border-start border-4 border-danger rounded-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">{{ $transaksi->kode_invoice }}</h6>
                                <small class="text-danger fw-bold">{{ $transaksi->tgl->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0 small text-muted">{{ $transaksi->member->nama }}</p>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
                            <p class="text-muted">Semua tagihan lunas!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Transaksi Terbaru</h5>
        </div>
        <div class="card-body px-0 pb-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0">Invoice</th>
                            <th class="border-0">Member</th>
                            <th class="border-0">Outlet</th>
                            <th class="border-0 text-center">Status</th>
                            <th class=\"border-0 text-center\">Pembayaran</th>
                            <th class=\"border-0 text-end pe-4\">Tanggal</th>
                            <th class=\"border-0 text-center\" style=\"width: 80px;\">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $transaksi)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">{{ $transaksi->kode_invoice }}</span>
                            </td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>
                                <span class="small text-muted"><i class="fas fa-map-marker-alt me-1"></i> {{ $transaksi->outlet->nama }}</span>
                            </td>
                            <td class="text-center">
                                @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                                <span class="badge rounded-pill bg-{{ $statusInfo['color'] ?? 'secondary' }} px-3">
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php $paymentInfo = $transaksi->getPaymentStatusInfo(); @endphp
                                <span class="badge rounded-pill bg-{{ $paymentInfo['color'] }} px-3" title="{{ $paymentInfo['label'] }}">
                                    {{ $paymentInfo['icon'] }}
                                </span>
                            </td>
                            <td class="text-end pe-4 text-muted small">
                                {{ $transaksi->tgl->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('kasir.transaksi.show', $transaksi) }}" class="btn btn-outline-primary" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-subtle { background-color: #e7f0ff !important; }
    .bg-info-subtle { background-color: #e1f5fe !important; }
    .hover-bg-light:hover { background-color: #f8f9fa; transition: 0.2s; }
    .card { transition: transform 0.2s ease; }
    .card:hover { transform: translateY(-2px); }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctxRevenue = document.getElementById('chartRevenue').getContext('2d');
        
        // Gradient background for chart
        let gradient = ctxRevenue.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(94, 114, 228, 0.3)');
        gradient.addColorStop(1, 'rgba(94, 114, 228, 0.0)');

        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: @json($revenueChart['labels']),
                datasets: [{
                    label: 'Pendapatan (IDR)',
                    data: @json($revenueChart['data']),
                    borderColor: '#5e72e4',
                    backgroundColor: gradient,
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#5e72e4',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        grid: { borderDash: [5, 5], color: '#e9ecef', drawBorder: false },
                        ticks: {
                            callback: value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value/1000) + 'k',
                            font: { size: 11 }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection