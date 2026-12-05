<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - {{ $orderOnline->kode_order }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-1">
            <i class="fas fa-receipt me-2"></i>Detail Pesanan
        </h1>
        <p class="text-muted">
            Kode Pesanan: <strong>{{ $orderOnline->kode_order }}</strong>
        </p>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <!-- Kolom Kiri - Detail Pesanan -->
        <div class="col-lg-8">
            <!-- Status Pesanan -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Status Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-{{ $orderOnline->getStatusInfo()['color'] }} rounded-pill p-3 me-3">
                            {{ $orderOnline->getStatusInfo()['icon'] }}
                        </span>
                        <div>
                            <h6 class="mb-1">{{ $orderOnline->getStatusInfo()['label'] }}</h6>
                            <p class="mb-0 text-muted small">Pesanan dibuat pada {{ $orderOnline->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Pelanggan -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nama</label>
                            <p class="fw-bold">{{ $orderOnline->member->nama }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Telepon</label>
                            <p class="fw-bold">{{ $orderOnline->member->tlp }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Alamat Pengiriman</label>
                            <p class="fw-bold">{{ $orderOnline->alamat_pengiriman }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Outlet</label>
                            <p class="fw-bold">{{ $orderOnline->outlet->nama }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Jadwal</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Jadwal Jemput</label>
                            <p class="fw-bold">{{ $orderOnline->jadwal_jemput->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Tipe Layanan</label>
                            <p class="fw-bold">
                                @if($orderOnline->tipe_layanan === 'jemput_antar')
                                    <span class="badge bg-success">Jemput & Antar</span>
                                @else
                                    <span class="badge bg-warning">Ambil Sendiri</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Item -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Detail Item</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tipe Laundry</th>
                                    <th style="width: 15%">Berat (kg)</th>
                                    <th style="width: 15%">Harga/kg</th>
                                    <th style="width: 15%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderOnline->details as $detail)
                                <tr>
                                    <td class="fw-bold">{{ $detail->paket->nama_paket }} ({{ $detail->paket->jenis }})</td>
                                    <td>{{ number_format($detail->berat, 2) }}</td>
                                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($orderOnline->catatan)
            <!-- Catatan -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Catatan</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $orderOnline->catatan }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Kolom Kanan - Ringkasan -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Ringkasan Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Berat:</span>
                            <strong>{{ number_format($orderOnline->total_berat, 2) }}</strong> kg
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Harga Laundry:</span>
                            <strong>Rp {{ number_format($orderOnline->total_harga, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span>Biaya Jemput & Antar:</span>
                            <strong>Rp {{ number_format($orderOnline->biaya_jemput_antar, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between" style="font-size: 1.25rem;">
                            <span>Total Pembayaran:</span>
                            <strong>Rp {{ number_format($orderOnline->total_pembayaran, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- Status Pembayaran -->
                    <div class="alert {{ $orderOnline->status_pembayaran === 'lunas' ? 'alert-success' : 'alert-warning' }}">
                        <h6 class="mb-2">
                            <i class="fas fa-credit-card me-2"></i>Status Pembayaran
                        </h6>
                        <p class="mb-0 fw-bold">
                            {{ $orderOnline->status_pembayaran === 'lunas' ? '✓ Lunas' : '⏳ Belum Bayar' }}
                        </p>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="mt-3 p-3 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-2">
                                    <i class="fas fa-university me-2"></i>Metode Pembayaran
                                </h6>
                                <p class="mb-1 fw-bold">
                                    @if($orderOnline->metode_pembayaran === 'cash')
                                        <span class="badge bg-success">💵 Cash (Bayar di Tempat)</span>
                                    @elseif($orderOnline->metode_pembayaran === 'transfer')
                                        <span class="badge bg-info">🏦 Transfer Bank</span>
                                    @elseif($orderOnline->metode_pembayaran === 'qris')
                                        <span class="badge bg-primary">📲 QRIS (Scan QR)</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </p>
                            </div>
                            @if($orderOnline->status_pembayaran === 'belum_bayar' && in_array($orderOnline->metode_pembayaran, ['transfer','qris']))
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadBuktiModal" title="Upload bukti pembayaran">
                                <i class="fas fa-upload"></i>
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Bukti Pembayaran Status (Transfer/QRIS) -->
                    @if(in_array($orderOnline->metode_pembayaran, ['transfer','qris']))
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6 class="mb-2">
                            <i class="fas fa-file-invoice me-2"></i>Bukti Pembayaran
                        </h6>
                        @if($orderOnline->bukti_pembayaran)
                            <div class="alert alert-success mb-0">
                                <p class="mb-2">✓ Bukti pembayaran sudah diunggah</p>
                                <a href="{{ route('customer.order-online.download-bukti', $orderOnline) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-download me-1"></i>Lihat Bukti
                                </a>
                                @if($orderOnline->status_pembayaran === 'belum_bayar')
                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#uploadBuktiModal">
                                    <i class="fas fa-sync-alt me-1"></i>Ganti Bukti
                                </button>
                                @endif
                            </div>
                        @else
                            @if($orderOnline->status_pembayaran === 'belum_bayar')
                            <p class="text-muted mb-2">Belum ada bukti pembayaran</p>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadBuktiModal">
                                <i class="fas fa-upload me-1"></i>Upload Bukti Pembayaran
                            </button>
                            @else
                            <p class="text-muted mb-0">Bukti pembayaran tidak tersedia</p>
                            @endif
                        @endif
                    </div>
                    @endif

                    <!-- QRIS Payment (show QR) -->
                    @if($orderOnline->metode_pembayaran === 'qris')
                    <div class="mt-3 p-3 bg-light rounded text-center">
                        <h6 class="mb-2">
                            <i class="fas fa-qrcode me-2"></i>QRIS
                        </h6>
                        <p class="mb-2 text-muted">Scan QR berikut untuk melakukan pembayaran.</p>
                        <div class="d-flex justify-content-center mb-2">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($orderOnline->kode_order.'|'.$orderOnline->outlet->nama) }}" alt="QRIS" style="max-width:100%;height:auto;" />
                        </div>
                        <small class="text-muted d-block">Gambar QR bersifat contoh, Anda bisa menggantinya di dashboard outlet nanti.</small>
                    </div>
                    @endif
                    <!-- Instruksi Transfer -->
                    @if($orderOnline->metode_pembayaran === 'transfer')
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6 class="mb-2">
                            <i class="fas fa-info-circle me-2"></i>Instruksi Transfer
                        </h6>
                        <p class="mb-1 text-muted">Silakan transfer sesuai jumlah pada <strong>Total Pembayaran</strong>.</p>
                        <p class="mb-1">Detail rekening outlet:</p>
                        @if($orderOnline->outlet->bank_name && $orderOnline->outlet->bank_account_number)
                            <p class="fw-bold mb-0">{{ $orderOnline->outlet->bank_name }} — {{ $orderOnline->outlet->bank_account_number }}</p>
                            @if($orderOnline->outlet->bank_account_name)
                                <p class="mb-0 small text-muted">a.n. {{ $orderOnline->outlet->bank_account_name }}</p>
                            @endif
                        @else
                            <p class="fw-bold mb-0">{{ $orderOnline->outlet->nama }} — {{ $orderOnline->outlet->tlp ?? 'Hubungi outlet untuk detail rekening' }}</p>
                        @endif
                        <small class="text-muted d-block mt-2">Jika Anda tidak mengetahui rekening tujuan, hubungi outlet untuk informasi rekening bank.</small>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('customer.order-online.select-member') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Upload Bukti Pembayaran -->
<div class="modal fade" id="uploadBuktiModal" tabindex="-1" aria-labelledby="uploadBuktiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h1 class="modal-title fs-5" id="uploadBuktiModalLabel">
                    <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                </h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUploadBukti" method="POST" action="{{ route('customer.order-online.upload-bukti', $orderOnline->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bukti_pembayaran" class="form-label">
                            <strong>Pilih File Bukti Pembayaran</strong>
                        </label>
                        <input type="file" class="form-control @error('bukti_pembayaran') is-invalid @enderror" 
                               id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*" required>
                        <small class="text-muted d-block mt-2">
                            Format: JPEG, PNG, JPG, GIF | Maksimal 5MB<br>
                            Silakan upload screenshot/foto bukti transfer pembayaran Anda
                        </small>
                        @error('bukti_pembayaran')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="imagePreview" style="display: none;" class="mb-3">
                        <label class="form-label">Preview Gambar:</label>
                        <div class="border rounded p-2">
                            <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 300px;">
                        </div>
                    </div>

                    <div class="alert alert-info mb-0">
                        <small>
                            <strong>📝 Catatan:</strong><br>
                            Pastikan bukti pembayaran Anda menunjukkan dengan jelas:<br>
                            ✓ Nama rekening pengirim<br>
                            ✓ Nominal transfer<br>
                            ✓ Tanggal & waktu transfer<br>
                            ✓ Bank tujuan
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload me-2"></i>Upload Bukti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Image preview
    document.getElementById('bukti_pembayaran')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImg').src = event.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    document.getElementById('formUploadBukti')?.addEventListener('submit', function(e) {
        const fileInput = document.getElementById('bukti_pembayaran');
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            alert('Silakan pilih file bukti pembayaran terlebih dahulu');
        }
    });
</script>
</body>
</html>
