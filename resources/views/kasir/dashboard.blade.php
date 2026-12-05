@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<style>
    /* Styling untuk tombol multi-tab */
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(45, 206, 137, 0.3);
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(251, 99, 64, 0.3);
    }
</style>

<div class="container-fluid">
    <!-- Page Header with Multi-Tab Button -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-money-bill-wave me-2"></i>Dashboard Kasir
        </h1>
        <button onclick="openOrderTab()" class="btn btn-lg btn-success" title="Buka tab baru untuk membuat transaksi order online">
            <i class="fas fa-window-maximize me-2"></i>Buat Tab Order Baru
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-receipt me-2"></i>Transaksi Hari Ini
                            </h6>
                            <h3 class="mb-0 text-primary fw-bold">{{ $transaksiHariIni }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-file-invoice-dollar"></i>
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
                                <i class="fas fa-hourglass-half me-2"></i>Proses
                            </h6>
                            <h3 class="mb-0 text-warning fw-bold">{{ $transaksiProses }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-spinner"></i>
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
                                <i class="fas fa-coins me-2"></i>Total Pendapatan
                            </h6>
                            <h3 class="mb-0 text-info fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        </div>
                        <div class="text-info" style="font-size: 2.5rem; opacity: 0.2;">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Queue Section -->
    <div class="row mb-4">
        <!-- Pesanan dengan Bukti Pembayaran yang Menunggu Verifikasi -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-image me-2"></i>Bukti Pembayaran Menunggu Verifikasi ({{ count($pesananDenganBukti) }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(count($pesananDenganBukti) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($pesananDenganBukti as $pesanan)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="grow">
                                        <h6 class="mb-1">
                                            <strong>{{ $pesanan->kode_order }}</strong>
                                        </h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="fas fa-user me-1"></i>{{ $pesanan->member->nama }}
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>{{ $pesanan->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-warning mb-2">
                                            📸 Ada Bukti
                                        </span>
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#buktiModal{{ $pesanan->id }}"
                                                title="Lihat bukti pembayaran">
                                            <i class="fas fa-eye me-1"></i>Lihat
                                        </button>
                                        @if($pesanan->transaksi)
                                        <a href="{{ route('kasir.transaksi.show', $pesanan->transaksi) }}" 
                                           class="btn btn-sm btn-primary"
                                           title="Edit dan verifikasi di halaman transaksi">
                                            <i class="fas fa-check me-1"></i>Verifikasi
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Modal untuk melihat bukti pembayaran -->
                            <div class="modal fade" id="buktiModal{{ $pesanan->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-image me-2"></i>Bukti Pembayaran - {{ $pesanan->kode_order }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/' . $pesanan->bukti_pembayaran) }}" 
                                                 alt="Bukti Pembayaran" 
                                                 class="img-fluid" 
                                                 style="max-height: 500px; object-fit: contain;">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-2"></i>Tutup
                                            </button>
                                            @if($pesanan->transaksi && $pesanan->transaksi->dibayar !== 'yes')
                                            <form action="{{ route('kasir.transaksi.verifyBukti', $pesanan->transaksi) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success" 
                                                        onclick="return confirm('Konfirmasi bukti pembayaran dan tandai transaksi sebagai LUNAS?');">
                                                    <i class="fas fa-check me-2"></i>Konfirmasi & Tandai Lunas
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-check-circle me-2" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p class="mt-2">Semua bukti pembayaran sudah diverifikasi ✅</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Antrian -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list-ol me-2"></i>Antrian ({{ count($antrian) }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(count($antrian) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($antrian as $item)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="grow">
                                        <h6 class="mb-1">
                                            <strong>{{ $item->kode_invoice }}</strong>
                                        </h6>
                                        <p class="mb-1 text-muted small">{{ $item->member->nama }}</p>
                                        <small class="text-muted">{{ $item->tgl->format('H:i') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-{{ $item->status === 'menunggu' ? 'warning' : ($item->status === 'dalam_antrian' ? 'info' : 'primary') }} mb-2">
                                            @if($item->status === 'menunggu')
                                                ⏳ Menunggu
                                            @elseif($item->status === 'dalam_antrian')
                                                📋 Antrian
                                            @elseif($item->status === 'sedang_diproses')
                                                ⚙️ Diproses
                                            @else
                                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                            @endif
                                        </span>
                                        <br>
                                        <a href="{{ route('kasir.transaksi.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-check-circle me-2" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p class="mt-2">Tidak ada antrian</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Transaksi Terbaru
                    </h5>
                    <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-2"></i>Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($transaksiTerbaru as $transaksi)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="grow">
                                    <h6 class="mb-1">
                                        <strong>{{ $transaksi->kode_invoice }}</strong>
                                    </h6>
                                    <p class="mb-1 small text-muted">{{ $transaksi->member->nama }}</p>
                                    <small class="text-muted">{{ $transaksi->tgl->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $transaksi->status === 'siap_ambil' || $transaksi->status === 'diambil' ? 'success' : 'warning' }} mb-2">
                                        @if($transaksi->status === 'menunggu')
                                            ⏳ Menunggu
                                        @elseif($transaksi->status === 'dalam_antrian')
                                            📋 Antrian
                                        @elseif($transaksi->status === 'sedang_diproses')
                                            ⚙️ Diproses
                                        @elseif($transaksi->status === 'siap_ambil')
                                            ✅ Siap Ambil
                                        @elseif($transaksi->status === 'diambil')
                                            ✔️ Diambil
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $transaksi->status)) }}
                                        @endif
                                    </span>
                                    <br>
                                    <span class="badge bg-{{ $transaksi->dibayar === 'yes' ? 'success' : 'danger' }}">
                                        {{ $transaksi->dibayar === 'yes' ? 'Lunas' : 'Belum' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox me-2"></i>Tidak ada transaksi
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Fungsi untuk membuka tab baru menuju halaman order/welcome
    function openOrderTab() {
        // Membuka jendela baru (tab) untuk halaman order online
        const orderWindow = window.open('{{ route("customer.order-online.select-member") }}', '_blank', 'width=1200,height=800,left=100,top=100');
        
        if (orderWindow) {
            // Fokus ke jendela baru jika berhasil dibuka
            orderWindow.focus();
        } else {
            // Tampilkan pesan jika popup diblokir
            alert('Popup diblokir. Silahkan izinkan popup di browser Anda.');
        }
    }

    // Fungsi untuk kembali ke kasir (bisa dipanggil dari halaman order)
    window.backToKasir = function() {
        window.close();
    }

    // Simpan referensi ke window kasir agar bisa diakses dari tab lain
    window.kasirWindowRef = window;
</script>
@endsection
