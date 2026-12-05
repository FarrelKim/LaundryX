<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-1">
            <i class="fas fa-history me-2"></i>Pesanan Saya
        </h1>
        <p class="text-muted">{{ $member->nama }} - {{ $member->tlp }}</p>
    </div>

    @if ($orders->count() > 0)
    <!-- Orders List -->
    <div class="row">
        @foreach($orders as $order)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="mb-1">{{ $order->kode_order }}</h6>
                            <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <span class="badge bg-{{ $order->getStatusInfo()['color'] }}">
                            {{ $order->getStatusInfo()['icon'] }} {{ $order->getStatusInfo()['label'] }}
                        </span>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <p class="mb-1">
                            <strong>{{ $order->outlet->nama }}</strong>
                        </p>
                        <small class="text-muted d-block">{{ $order->alamat_pengiriman }}</small>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Berat</small>
                            <strong>{{ number_format($order->total_berat, 2) }} kg</strong>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Total Bayar</small>
                            <strong class="text-primary">Rp {{ number_format($order->total_pembayaran, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('customer.order-online.show', $order->id) }}" class="btn btn-sm btn-primary flex-fill">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </a>
                        <span class="badge bg-{{ $order->status_pembayaran === 'lunas' ? 'success' : 'warning' }} d-flex align-items-center px-2">
                            {{ $order->status_pembayaran === 'lunas' ? '✓ Lunas' : '⏳ Belum Bayar' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
    @endif

    @else
    <!-- Empty State -->
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
        <h5 class="mt-3">Belum ada pesanan</h5>
        <p class="mb-3">Anda belum membuat pesanan laundry online</p>
        <a href="{{ route('customer.order-online.select-member') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Pesanan Baru
        </a>
    </div>
    @endif

    <!-- Info Box -->
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-truck" style="font-size: 2rem; color: #007bff;"></i>
                    <h6 class="mt-2">Jemput Gratis</h6>
                    <p class="small text-muted mb-0">Kami akan menjemput pakaian Anda</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-star" style="font-size: 2rem; color: #28a745;"></i>
                    <h6 class="mt-2">Kualitas Terjamin</h6>
                    <p class="small text-muted mb-0">Layanan profesional dan berpengalaman</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-home" style="font-size: 2rem; color: #ffc107;"></i>
                    <h6 class="mt-2">Antar ke Rumah</h6>
                    <p class="small text-muted mb-0">Kami akan mengantar kembali pakaian Anda</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
