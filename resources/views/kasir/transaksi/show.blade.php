@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header with Back Button -->
    <div class="mb-4">
        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-secondary">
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
                                <i class="fas fa-user me-2"></i>Member
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->member->nama }}</h6>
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
                                <i class="fas fa-clock me-2"></i>Status
                            </p>
                            @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                            <span class="badge bg-{{ $statusInfo['color'] ?? 'info' }} p-2">
                                {{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}
                            </span>
                            <br>
                            <small class="text-muted">{{ $statusInfo['description'] ?? '' }}</small>
                            <!-- Quick Status Update Form -->
                            <form action="{{ route('kasir.transaksi.updateStatus', $transaksi) }}" method="POST" class="mt-2 d-inline">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <select name="status" class="form-select form-select-sm" required>
                                        <option value="">-- Update Status --</option>
                                        <option value="menunggu" {{ $transaksi->status === 'menunggu' ? 'selected' : '' }}>📋 Menunggu</option>
                                        <option value="dalam_antrian" {{ $transaksi->status === 'dalam_antrian' ? 'selected' : '' }}>📝 Dalam Antrian</option>
                                        <option value="sedang_diproses" {{ $transaksi->status === 'sedang_diproses' ? 'selected' : '' }}>⏳ Sedang Diproses</option>
                                        <option value="siap_ambil" {{ $transaksi->status === 'siap_ambil' ? 'selected' : '' }}>✅ Siap Ambil</option>
                                        <option value="diambil" {{ $transaksi->status === 'diambil' ? 'selected' : '' }}>🚚 Diambil</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary btn-sm" onclick="return confirm('Apakah Anda yakin ingin mengupdate status transaksi ini?');">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-money-bill me-2"></i>Status Pembayaran
                            </p>
                            @php $paymentInfo = $transaksi->getPaymentStatusInfo(); @endphp
                            <span class="badge bg-{{ $paymentInfo['color'] }}">
                                {{ $paymentInfo['label'] }}
                            </span>
                        </div>
                        <div class="col-md-6 mb-0">
                            <p class="text-muted mb-1">
                                <i class="fas fa-user-tie me-2"></i>Kasir
                            </p>
                            <h6 class="fw-bold">{{ $transaksi->user->nama }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Timeline -->
            @include('kasir.transaksi.partials.status-timeline')

            <!-- Detail Items Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Detail Paket
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-atlantis mb-0">
                            <thead>
                                <tr>
                                    <th>Paket</th>
                                    <th style="width: 10%">Qty</th>
                                    <th style="width: 15%">Harga Satuan</th>
                                    <th style="width: 15%">Subtotal</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi->detailTransaksis as $detail)
                                <tr>
                                    <td>{{ $detail->paket->nama_paket }}</td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp {{ number_format($detail->paket->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <strong class="text-success">
                                            Rp {{ number_format($detail->paket->harga * $detail->qty, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $detail->keterangan ?? '-' }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar - Cost Summary -->
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>Rincian Biaya
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = $transaksi->detailTransaksis->sum(function($d) {
                            return $d->paket->harga * $d->qty;
                        });
                        $diskon = ($subtotal * $transaksi->diskon) / 100;
                        $total = $subtotal - $diskon + $transaksi->biaya_tambahan + $transaksi->pajak;
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Diskon ({{ $transaksi->diskon }}%)</span>
                            <span class="text-danger">-Rp {{ number_format($diskon, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Biaya Tambahan</span>
                            <strong>Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Pajak</span>
                            <strong>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Total Bayar</h6>
                            <h6 class="mb-0 text-success fw-bold">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </h6>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('kasir.transaksi.print', $transaksi) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print me-2"></i>Cetak Struk
                        </a>
                        <a href="{{ route('kasir.transaksi.edit', $transaksi) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Pembayaran & Status
                        </a>
                    </div>
                    @if($transaksi->orderOnline)
                        @if($transaksi->orderOnline->bukti_pembayaran)
                            <hr>
                            <h6 class="mt-3">Bukti Pembayaran (Order: {{ $transaksi->orderOnline->kode_order }})</h6>
                            <div class="mt-2">
                                <a href="{{ route('customer.order-online.download-bukti', $transaksi->orderOnline) }}" target="_blank">
                                    <img src="{{ route('customer.order-online.download-bukti', $transaksi->orderOnline) }}" alt="Bukti Pembayaran" class="img-fluid img-thumbnail" style="max-height:200px;">
                                </a>
                            </div>
                            @if($transaksi->dibayar !== 'yes')
                                <form action="{{ route('kasir.transaksi.verifyBukti', $transaksi) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Verifikasi bukti pembayaran dan tandai transaksi sebagai lunas?');">
                                        <i class="fas fa-check me-2"></i>Verifikasi Bukti & Tandai Lunas
                                    </button>
                                </form>
                            @endif
                        @endif

                        @if(($transaksi->orderOnline->metode_pembayaran ?? '') === 'cash' && ($transaksi->orderOnline->status_pembayaran ?? '') !== 'lunas' && $transaksi->dibayar !== 'yes')
                            <hr>
                            <form action="{{ route('kasir.transaksi.verifyCash', $transaksi) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Konfirmasi pembayaran tunai dan tandai pesanan sebagai lunas?');">
                                    <i class="fas fa-money-bill-wave me-2"></i>Verifikasi Pembayaran (Cash)
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
