<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - {{ $member->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid mt-4">
    <!-- Header with Back Button -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-plus-circle me-2"></i>Buat Pesanan Baru
            </h1>
            <p class="text-muted mb-0">
                <i class="fas fa-user me-1"></i>{{ $member->nama }} | 
                <i class="fas fa-store me-1"></i>{{ $outlet->nama }}
            </p>
        </div>
        
    </div>

    <!-- Debug Info -->
    <div id="debugInfo" class="alert alert-info" style="display: none;">
        <strong>Debug:</strong> <span id="debugText">Loading pakets...</span>
    </div>

    <form action="{{ route('customer.order-online.store') }}" method="POST" id="formPesanan">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="mb-2"><i class="fas fa-exclamation-circle me-2"></i>Terjadi Kesalahan!</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row">
            <!-- Kolom Kiri - Form -->
            <div class="col-lg-8">
                <!-- Informasi Pengiriman -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="id_member" value="{{ $member->id }}">
                        <input type="hidden" name="id_outlet" value="{{ $outlet->id }}">

                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label fw-bold">Alamat Pengiriman</label>
                            <textarea class="form-control @error('alamat_pengiriman') is-invalid @enderror" 
                                      id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required>{{ old('alamat_pengiriman') }}</textarea>
                            @error('alamat_pengiriman')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipe_layanan" class="form-label fw-bold">Tipe Layanan</label>
                                <select class="form-select @error('tipe_layanan') is-invalid @enderror" 
                                    id="tipe_layanan" name="tipe_layanan" required onchange="updateTotal()">
                                    <option value="jemput_antar" {{ old('tipe_layanan', 'jemput_antar') === 'jemput_antar' ? 'selected' : '' }}>
                                        Jemput & Antar (Rp 15.000)
                                    </option>
                                    <option value="ambil_sendiri" {{ old('tipe_layanan') === 'ambil_sendiri' ? 'selected' : '' }}>
                                        Ambil Sendiri
                                    </option>
                                </select>
                                @error('tipe_layanan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jadwal_jemput" class="form-label fw-bold">Jadwal Jemput</label>
                                <input type="datetime-local" class="form-control @error('jadwal_jemput') is-invalid @enderror" 
                                       id="jadwal_jemput" name="jadwal_jemput" value="{{ old('jadwal_jemput') }}" required>
                                @error('jadwal_jemput')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label fw-bold">Metode Pembayaran</label>
                            <select class="form-select @error('metode_pembayaran') is-invalid @enderror" 
                                    id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="cash" {{ old('metode_pembayaran') === 'cash' ? 'selected' : '' }}>
                                    <i class="fas fa-money-bill-wave me-1"></i>Cash (Bayar di Tempat)
                                </option>
                                <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>
                                    <i class="fas fa-university me-1"></i>Transfer Bank
                                </option>
                                <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>
                                    <i class="fas fa-qrcode me-1"></i>QRIS (Scan QR)
                                </option>
                            </select>
                            @error('metode_pembayaran')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">⏩ Bukti pembayaran dapat diunggah setelah membuat transaksi</small>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2" 
                                      placeholder="Contoh: Ada noda membandel, hati-hati dengan kancing">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Item Pesanan -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Item Pesanan</h5>
                        <button type="button" class="btn btn-sm btn-primary" id="btnTambahItem" onclick="tambahItem()">
                            <i class="fas fa-plus me-1"></i>Tambah Item
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div id="itemContainer" class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 35%">Tipe Laundry</th>
                                        <th style="width: 20%">Harga/kg</th>
                                        <th style="width: 25%">Berat (kg)</th>
                                        <th style="width: 15%">Subtotal</th>
                                        <th style="width: 5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="itemList">
                                    <!-- Items will be added here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan - Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Berat:</span>
                                <strong id="totalBerat">0</strong> kg
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total Harga:</span>
                                <strong id="totalHarga">Rp 0</strong>
                            </div>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <span>Biaya Jemput & Antar:</span>
                                <strong id="biayaJemput">Rp 15.000</strong>
                            </div>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <span>Metode Pembayaran:</span>
                                <strong id="metodePembayaranDisplay">-</strong>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between" style="font-size: 1.25rem;">
                                <span>Total Pembayaran:</span>
                                <strong id="totalPembayaran">Rp 15.000</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100" id="btnSubmit">
                            <i class="fas fa-check me-2"></i>Buat Pesanan
                        </button>
                        <a href="{{ route('customer.order-online.select-member') }}" class="btn btn-secondary btn-sm w-100 mt-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<input type="hidden" id="biaya_jemput_antar" name="biaya_jemput_antar" value="15000">

<script>
// Global variables
let itemCount = 0;
let pakets = [];

// Load pakets on page load
async function loadPakets() {
    try {
        const outletId = {{ $outlet->id }};
        console.log('Loading pakets for outlet:', outletId);
        
        const response = await fetch(`/order-online/api/pakets?outlet_id=${outletId}`);
        const data = await response.json();
        
        pakets = data;
        console.log('✓ Pakets loaded:', pakets);
        console.log('Total pakets:', pakets.length);
        
        // Show debug info
        document.getElementById('debugInfo').style.display = 'block';
        if (pakets.length > 0) {
            document.getElementById('debugText').innerHTML = `✓ ${pakets.length} paket tersedia. Contoh: <strong>${pakets[0].nama_paket}</strong> (Rp ${pakets[0].harga}/kg)`;
        } else {
            document.getElementById('debugText').innerHTML = '⚠ Tidak ada paket untuk outlet ini';
        }
        
        // Add first item automatically
        tambahItem();
        
    } catch (error) {
        console.error('❌ Error loading pakets:', error);
        document.getElementById('debugInfo').style.display = 'block';
        document.getElementById('debugText').innerHTML = '❌ Error: ' + error.message;
        alert('Gagal memuat data paket. Silakan refresh halaman.');
    }
}

// Load pakets when page loads
window.addEventListener('load', loadPakets);

// Add item to list
function tambahItem() {
    if (pakets.length === 0) {
        alert('Mohon tunggu, data paket sedang dimuat...');
        console.warn('Pakets not loaded yet');
        return;
    }
    
    const id = itemCount;
    
    // Build HTML for paket options
    const paketOptions = pakets.map(p => 
        `<option value="${p.id}" data-harga="${p.harga}">${p.nama_paket} (${p.jenis})</option>`
    ).join('');
    
    const html = `
        <tr id="item-${id}">
            <td>
                <select class="form-select form-select-sm paket-select" name="paket_id[]" required onchange="updateItemRow(${id})">
                    <option value="">-- Pilih Tipe --</option>
                    ${paketOptions}
                </select>
            </td>
            <td><span class="harga-satuan">Rp 0</span></td>
            <td>
                <input type="number" class="form-control form-control-sm berat-input" name="berat[]" 
                       placeholder="0" min="0.1" step="0.1" required oninput="updateItemRow(${id})">
            </td>
            <td><span class="subtotal">Rp 0</span></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" onclick="hapusItem(${id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;
    
    const tbody = document.getElementById('itemList');
    const tr = document.createElement('tr');
    tr.id = 'item-' + id;
    tr.innerHTML = html.replace(`<tr id="item-${id}">`, '').replace('</tr>', '');
    tbody.appendChild(tr);
    
    itemCount++;
    console.log(`✓ Item ${id} added. Total items: ${itemCount}`);
}

// Update item row harga dan subtotal
function updateItemRow(id) {
    const row = document.getElementById('item-' + id);
    if (!row) {
        console.error('Row not found:', id);
        return;
    }
    
    const select = row.querySelector('select[name="paket_id[]"]');
    const beratInput = row.querySelector('input[name="berat[]"]');
    
    if (!select || !beratInput) {
        console.error('Select or berat input not found');
        return;
    }
    
    const paketId = parseInt(select.value);
    const berat = parseFloat(beratInput.value) || 0;
    
    // Find paket from array
    const paket = pakets.find(p => p.id === paketId);
    
    if (paket && paketId > 0) {
        const harga = parseFloat(paket.harga) || 0;
        const subtotal = harga * berat;
        
        row.querySelector('.harga-satuan').textContent = 'Rp ' + formatCurrency(harga);
        row.querySelector('.subtotal').textContent = 'Rp ' + formatCurrency(subtotal);
        
        console.log(`Item ${id}: ${paket.nama_paket} x ${berat}kg = Rp ${subtotal}`);
    } else {
        row.querySelector('.harga-satuan').textContent = 'Rp 0';
        row.querySelector('.subtotal').textContent = 'Rp 0';
    }
    
    updateTotal();
    console.log(`updateItemRow(${id}) called - Berat: ${berat}`);
}

// Remove item
function hapusItem(id) {
    const item = document.getElementById('item-' + id);
    if (item) {
        item.remove();
        console.log(`✓ Item ${id} removed`);
        updateTotal();
    }
}

// Update total summary
function updateTotal() {
    let totalHarga = 0;
    let totalBerat = 0;
    
    const rows = document.querySelectorAll('#itemList tr');
    rows.forEach(row => {
        const select = row.querySelector('select[name="paket_id[]"]');
        const beratInput = row.querySelector('input[name="berat[]"]');
        
        if (select && beratInput && select.value) {
            const paketId = parseInt(select.value);
            const berat = parseFloat(beratInput.value) || 0;
            const paket = pakets.find(p => p.id === paketId);
            
            if (paket) {
                totalHarga += paket.harga * berat;
                totalBerat += berat;
            }
        }
    });
    
    document.getElementById('totalBerat').textContent = totalBerat.toFixed(2);
    document.getElementById('totalHarga').textContent = 'Rp ' + formatCurrency(totalHarga);

    // Pass numeric totalHarga to biaya update to ensure correct calculation
    updateBiayaJemput(totalHarga);
}

// Update biaya jemput based on service type
function updateBiayaJemput(totalHarga = 0) {
    const tipeLayanan = document.getElementById('tipe_layanan').value;
    const biayaJemput = tipeLayanan === 'jemput_antar' ? 15000 : 0;

    document.getElementById('biaya_jemput_antar').value = biayaJemput;
    document.getElementById('biayaJemput').textContent = 'Rp ' + formatCurrency(biayaJemput);

    const totalPembayaran = (parseFloat(totalHarga) || 0) + biayaJemput;

    document.getElementById('totalPembayaran').textContent = 'Rp ' + formatCurrency(totalPembayaran);
}

// Format currency
function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID').format(value);
}

// Update metode pembayaran display
function updateMetodePembayaran() {
    const metode = document.getElementById('metode_pembayaran').value;
    const display = {
        'cash': '💵 Cash (Bayar di Tempat)',
        'transfer': '🏦 Transfer Bank',
        'qris': '📲 QRIS (Scan QR)'
    };
    
    const displayText = display[metode] || '-';
    document.getElementById('metodePembayaranDisplay').textContent = displayText;
    console.log(`Metode pembayaran: ${metode}`);
}

// Add event listener untuk metode pembayaran
document.getElementById('metode_pembayaran')?.addEventListener('change', updateMetodePembayaran);

// Form submit validation
document.getElementById('formPesanan').addEventListener('submit', function(e) {
    const rows = document.querySelectorAll('#itemList tr');
    const metode = document.getElementById('metode_pembayaran').value;
    
    console.log('Form submit - checking items...');
    
    if (rows.length === 0) {
        e.preventDefault();
        alert('❌ Silakan tambahkan minimal satu item laundry');
        return false;
    }
    
    if (!metode) {
        e.preventDefault();
        alert('❌ Silakan pilih metode pembayaran');
        return false;
    }
    
    let hasError = false;
    rows.forEach((row, index) => {
        const select = row.querySelector('select[name="paket_id[]"]');
        const beratInput = row.querySelector('input[name="berat[]"]');
        
        const paketId = select ? select.value : '';
        const berat = beratInput ? beratInput.value : '';
        
        console.log(`Item ${index}: paketId="${paketId}", berat="${berat}"`);
        
        if (!paketId || !berat) {
            hasError = true;
            console.error(`Item ${index} tidak lengkap!`);
        }
    });
    
    if (hasError) {
        e.preventDefault();
        alert('❌ Silakan lengkapi semua item (pilih paket dan masukkan berat)');
        return false;
    }
    
    console.log('✓ Form validation passed, submitting...');
});

// removed closeOrderTab() to prevent returning to kasir
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
