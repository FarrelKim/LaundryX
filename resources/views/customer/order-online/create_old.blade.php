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
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-1">
            <i class="fas fa-plus-circle me-2"></i>Buat Pesanan Mani Baru
        </h1>
        <p class="text-muted mb-0">
            <i class="fas fa-user me-1"></i>{{ $member->nama }} | 
            <i class="fas fa-store me-1"></i>{{ $outlet->nama }}
        </p>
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
                        <div id="debugInfo" class="alert alert-info" style="display: none;">
                            <small><strong>Debug:</strong> <span id="debugText">Loading...</span></small>
                        </div>
                        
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
                                        id="tipe_layanan" name="tipe_layanan" required>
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
                        <button type="button" class="btn btn-sm btn-primary" id="btnTambahItem">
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

<!-- Hidden input untuk biaya jemput -->
<input type="hidden" id="biaya_jemput_antar" name="biaya_jemput_antar" value="15000">

<script>
let itemCount = 0;
let pakets = []; // Will be loaded via AJAX

// Load pakets from API
async function loadPakets() {
    try {
        const outletId = document.querySelector('input[name="id_outlet"]').value;
        console.log('Loading pakets for outlet:', outletId);
        
        const response = await fetch(`/order-online/api/pakets?outlet_id=${outletId}`);
        const data = await response.json();
        
        pakets = data;
        console.log('Pakets loaded:', pakets);
        
        if (pakets.length > 0) {
            document.getElementById('debugInfo').style.display = 'block';
            document.getElementById('debugText').textContent = `✓ ${pakets.length} pakets loaded. First: ${pakets[0].nama_paket} (Rp ${pakets[0].harga})`;
        } else {
            document.getElementById('debugInfo').style.display = 'block';
            document.getElementById('debugText').textContent = '⚠ Pakets kosong untuk outlet ini';
        }
    } catch (error) {
        console.error('Error loading pakets:', error);
        document.getElementById('debugInfo').style.display = 'block';
        document.getElementById('debugText').textContent = '✗ Error: ' + error.message;
    }
}

// Load pakets on page load
document.addEventListener('DOMContentLoaded', loadPakets);

document.getElementById('btnTambahItem').addEventListener('click', function() {
    tambahItem();
});

document.getElementById('tipe_layanan').addEventListener('change', function() {
    updateBiayaJemput();
});

// Form submit validation
document.getElementById('formPesanan').addEventListener('submit', function(e) {
    const itemRows = document.querySelectorAll('#itemList tr');
    
    console.log('Form submitted with', itemRows.length, 'items');
    
    if (itemRows.length === 0) {
        e.preventDefault();
        alert('Silakan tambahkan minimal satu item laundry');
        return false;
    }
    
    // Validate all items have paket and berat
    let hasError = false;
    itemRows.forEach((row, index) => {
        const paketIdInput = row.querySelector('input[name="paket_id[]"]');
        const beratInput = row.querySelector('input[name="berat[]"]');
        
        const paketId = paketIdInput ? paketIdInput.value : '';
        const berat = beratInput ? beratInput.value : '';
        
        console.log(`Item ${index}: paketId="${paketId}", berat="${berat}"`);
        
        if (!paketId || !berat) {
            console.error(`Item ${index} INCOMPLETE - paketId: "${paketId}", berat: "${berat}"`);
            hasError = true;
        }
    });
    
    if (hasError) {
        e.preventDefault();
        alert('Silakan lengkapi semua item (pilih paket dan masukkan berat)');
        return false;
    }
    
    console.log('Form validation passed, submitting...');
});

function tambahItem() {
    if (pakets.length === 0) {
        alert('Pakets belum ter-load! Console: ' + JSON.stringify(pakets));
        return;
    }
    
    const paketOptions = pakets.map(p => {
        return `<option value="${p.id}" data-harga="${p.harga}">${p.nama_paket} (${p.jenis})</option>`;
    }).join('');
    
    const html = `
        <tr id="item-${itemCount}">
            <td>
                <select class="form-select form-select-sm paket-select" data-id="${itemCount}" required>
                    <option value="">-- Pilih Tipe --</option>
                    ${paketOptions}
                </select>
            </td>
            <td><span class="harga-satuan">Rp 0</span></td>
            <td>
                <input type="number" class="form-control form-control-sm berat-input" data-id="${itemCount}" 
                       placeholder="0" min="0.1" step="0.1" required>
                <input type="hidden" name="paket_id[]" value="">
                <input type="hidden" name="berat[]" value="">
            </td>
            <td><span class="subtotal">Rp 0</span></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger btn-remove" data-id="${itemCount}">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;
    
    document.getElementById('itemList').insertAdjacentHTML('beforeend', html);
    
    // Add event listeners
    document.querySelector(`select[data-id="${itemCount}"]`).addEventListener('change', function(e) {
        updateItemRow(itemCount);
    });
    
    document.querySelector(`input[data-id="${itemCount}"]`).addEventListener('input', function() {
        updateItemRow(itemCount);
    });
    
    document.querySelector(`button[data-id="${itemCount}"]`).addEventListener('click', function() {
        hapusItem(itemCount);
    });
    
    itemCount++;
}

function updateItemRow(id) {
    const select = document.querySelector(`select[data-id="${id}"]`);
    const beratInput = document.querySelector(`input[data-id="${id}"]`);
    const row = document.getElementById(`item-${id}`);
    
    if (!select || !beratInput || !row) {
        console.error(`Item ${id} not found in DOM`);
        return;
    }
    
    const paketId = select.value;
    const beratValue = parseFloat(beratInput.value) || 0;
    
    // Update hidden inputs for form submission
    const paketIdInput = row.querySelector('input[name="paket_id[]"]');
    const beratValueInput = row.querySelector('input[name="berat[]"]');
    
    if (paketIdInput) {
        paketIdInput.value = paketId;
        console.log(`Updated paket_id to: ${paketId}`);
    }
    if (beratValueInput) {
        beratValueInput.value = beratValue;
        console.log(`Updated berat to: ${beratValue}`);
    }
    
    // Calculate subtotal dari pakets array
    if (paketId) {
        const paket = pakets.find(p => p.id === parseInt(paketId));
        if (paket) {
            const harga = parseFloat(paket.harga) || 0;
            const subtotal = harga * beratValue;
            
            row.querySelector('.harga-satuan').textContent = 'Rp ' + formatCurrency(harga);
            row.querySelector('.subtotal').textContent = 'Rp ' + formatCurrency(subtotal);
            
            console.log(`Paket: ${paket.nama_paket}, Harga: ${harga}, Berat: ${beratValue}, Subtotal: ${subtotal}`);
        } else {
            console.error(`Paket dengan id ${paketId} tidak ditemukan`);
            row.querySelector('.harga-satuan').textContent = 'Rp 0';
            row.querySelector('.subtotal').textContent = 'Rp 0';
        }
    } else {
        row.querySelector('.harga-satuan').textContent = 'Rp 0';
        row.querySelector('.subtotal').textContent = 'Rp 0';
    }
    
    updateTotal();
}

function hapusItem(id) {
    const item = document.getElementById(`item-${id}`);
    if (item) item.remove();
    updateTotal();
}

function updateTotal() {
    let totalHarga = 0;
    let totalBerat = 0;
    
    document.querySelectorAll('#itemList tr').forEach(row => {
        const berat = parseFloat(row.querySelector('.berat-value').value) || 0;
        const select = row.querySelector('.paket-select');
        
        if (select.value) {
            const option = select.querySelector(`option[value="${select.value}"]`);
            const harga = parseFloat(option.dataset.harga);
            totalHarga += harga * berat;
            totalBerat += berat;
        }
    });
    
    document.getElementById('totalBerat').textContent = totalBerat.toFixed(2);
    document.getElementById('totalHarga').textContent = 'Rp ' + formatCurrency(totalHarga);
    
    updateBiayaJemput();
}

function updateBiayaJemput() {
    const tipeLayanan = document.getElementById('tipe_layanan').value;
    const biayaJemput = tipeLayanan === 'jemput_antar' ? 15000 : 0;
    
    document.getElementById('biaya_jemput_antar').value = biayaJemput;
    document.getElementById('biayaJemput').textContent = 'Rp ' + formatCurrency(biayaJemput);
    
    const totalHargaText = document.getElementById('totalHarga').textContent;
    const totalHarga = parseInt(totalHargaText.replace(/\D/g, '')) || 0;
    const totalPembayaran = totalHarga + biayaJemput;
    
    document.getElementById('totalPembayaran').textContent = 'Rp ' + formatCurrency(totalPembayaran);
}

function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID').format(value);
}

// Add first item automatically
tambahItem();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
