@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header with Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <!-- Transaction Info Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-file-invoice me-2"></i>Informasi Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-barcode me-2"></i>No Invoice
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->kode_invoice }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-store me-2"></i>Outlet
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->outlet->nama }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-user me-2"></i>Member
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->member->nama }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-user-tie me-2"></i>Kasir
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->user->nama }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-calendar me-2"></i>Tanggal Transaksi
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->tgl->format('d/m/Y H:i') }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-hourglass-end me-2"></i>Batas Waktu
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->batas_waktu->format('d/m/Y H:i') }}</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-tasks me-2"></i>Status
                            </p>
                            @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                            <span class="badge bg-{{ $statusInfo['color'] ?? 'info' }} fs-6">
                                {{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}
                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-money-bill me-2"></i>Pembayaran
                            </p>
                            <span class="badge bg-{{ $transaksi->dibayar === 'yes' ? 'success' : 'warning' }} fs-6">
                                {{ $transaksi->dibayar === 'yes' ? '✓ Lunas' : '⏳ Belum' }}
                            </span>
                            @if($transaksi->dibayar === 'yes' && $transaksi->tgl_bayar)
                            <br><small class="text-muted">Dibayar: {{ $transaksi->tgl_bayar->format('d/m/Y H:i') }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paket Details Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-box me-2"></i>Detail Paket
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-atlantis mb-0">
                            <thead>
                                <tr>
                                    <th>Paket</th>
                                    <th style="width: 15%">Qty</th>
                                    <th style="width: 20%">Harga</th>
                                    <th style="width: 20%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi->detailTransaksis as $detail)
                                <tr>
                                    <td>
                                        <strong>{{ $detail->paket->nama }}</strong>
                                        @if($detail->keterangan)
                                        <br><small class="text-muted">{{ $detail->keterangan }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp {{ number_format($detail->paket->harga, 0, ',', '.') }}</td>
                                    <td><strong>Rp {{ number_format($detail->paket->harga * $detail->qty, 0, ',', '.') }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Pricing Summary Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>Ringkasan Harga
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal Paket:</span>
                        <strong>Rp {{ number_format($transaksi->getSubtotal(), 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Biaya Tambahan:</span>
                        <span>Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon ({{ $transaksi->diskon }}%):</span>
                        <span>-Rp {{ number_format($transaksi->getDiskonAmount(), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak:</span>
                        <span>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-primary">Rp {{ number_format($transaksi->getTotal(), 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Card -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Aksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.transaksi.edit', $transaksi) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Transaksi
                        </a>
                        <form action="{{ route('admin.transaksi.destroy', $transaksi) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Transaksi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection