@extends('layouts.app')

@section('title', 'Buat Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-0">
            <i class="fas fa-plus-circle me-2"></i>Buat Transaksi Baru
        </h1>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clipboard me-2"></i>Formulir Transaksi
            </h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h6 class="mb-2">
                    <i class="fas fa-exclamation-circle me-2"></i>Terjadi Kesalahan!
                </h6>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <form action="{{ route('kasir.transaksi.store') }}" method="POST">
                @csrf

                <!-- Section 1: Basic Info -->
                <div class="mb-4">
                    <h6 class="mb-3 text-muted">
                        <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_member" class="form-label">
                                <i class="fas fa-user me-2"></i>Member
                            </label>
                            <div class="input-group">
                                <select class="form-select @error('id_member') is-invalid @enderror" 
                                        id="id_member" name="id_member" required>
                                    <option value="">-- Pilih Member --</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('id_member') === (string)$member->id ? 'selected' : '' }}>
                                        {{ $member->nama }} - {{ $member->tlp }}
                                    </option>
                                    @endforeach
                                </select>
                                <a href="{{ route('kasir.member.create') }}" class="btn btn-outline-primary" title="Tambah Member Baru">
                                    <i class="fas fa-user-plus"></i>
                                </a>
                            </div>
                            @error('id_member')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tgl" class="form-label">
                                <i class="fas fa-calendar me-2"></i>Tanggal Transaksi
                            </label>
                            <input type="datetime-local" class="form-control @error('tgl') is-invalid @enderror" 
                                   id="tgl" name="tgl" value="{{ old('tgl', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('tgl')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="batas_waktu" class="form-label">
                                <i class="fas fa-hourglass-end me-2"></i>Batas Waktu Pengambilan
                            </label>
                            <input type="datetime-local" class="form-control @error('batas_waktu') is-invalid @enderror" 
                                   id="batas_waktu" name="batas_waktu" value="{{ old('batas_waktu') }}" required>
                            @error('batas_waktu')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="diskon" class="form-label">
                                <i class="fas fa-percent me-2"></i>Diskon (%)
                            </label>
                            <input type="number" class="form-control @error('diskon') is-invalid @enderror" 
                                   id="diskon" name="diskon" value="{{ old('diskon', 0) }}" min="0" max="100" step="0.01" required>
                            @error('diskon')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="biaya_tambahan" class="form-label">
                                <i class="fas fa-plus-circle me-2"></i>Biaya Tambahan (Rp)
                            </label>
                            <input type="number" class="form-control @error('biaya_tambahan') is-invalid @enderror" 
                                   id="biaya_tambahan" name="biaya_tambahan" value="{{ old('biaya_tambahan', 0) }}" min="0" required>
                            @error('biaya_tambahan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pajak" class="form-label">
                                <i class="fas fa-receipt me-2"></i>Pajak (Rp)
                            </label>
                            <input type="number" class="form-control @error('pajak') is-invalid @enderror" 
                                   id="pajak" name="pajak" value="{{ old('pajak', 0) }}" min="0" required>
                            @error('pajak')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section 2: Detail Items -->
                <div class="mb-4">
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">
                            <i class="fas fa-box me-2"></i>Detail Paket
                        </h6>
                    </div>

                    <div id="paket-container">
                        <div class="paket-item card mb-3" id="paket-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="form-label">
                                            <i class="fas fa-box-open me-2"></i>Paket
                                        </label>
                                        <select class="form-select @error('paket.0.id_paket') is-invalid @enderror" 
                                                name="paket[0][id_paket]" required>
                                            <option value="">Pilih Paket</option>
                                            @foreach($pakets as $paket)
                                            <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">
                                                {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            <i class="fas fa-calculator me-2"></i>Qty
                                        </label>
                                        <input type="number" class="form-control @error('paket.0.qty') is-invalid @enderror" 
                                               name="paket[0][qty]" step="0.1" min="0.1" value="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            <i class="fas fa-comment me-2"></i>Keterangan
                                        </label>
                                        <input type="text" class="form-control" name="paket[0][keterangan]" placeholder="Optional">
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="removePaket(0)" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="mb-4" id="summary-section">
                    <h6 class="mb-3 text-muted">
                        <i class="fas fa-calculator me-2"></i>Ringkasan Harga
                    </h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Harga</label>
                            <p><strong id="totalHarga">Rp 0</strong></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Pembayaran</label>
                            <p><strong id="totalPembayaran">Rp 0</strong></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p id="debug-output" class="text-muted" style="font-size:0.9rem;"></p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Buat Transaksi
                    </button>
                    <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let paketCount = 1;

function addPaket() {
    const container = document.getElementById('paket-container');
    const html = `
        <div class="paket-item card mb-3" id="paket-${paketCount}">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <label class="form-label">
                            <i class="fas fa-box-open me-2"></i>Paket
                        </label>
                        <select class="form-select" name="paket[${paketCount}][id_paket]" required>
                            <option value="">Pilih Paket</option>
                            @foreach($pakets as $paket)
                            <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">
                                {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">
                            <i class="fas fa-calculator me-2"></i>Qty
                        </label>
                        <input type="number" class="form-control" name="paket[${paketCount}][qty]" step="0.1" min="0.1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">
                            <i class="fas fa-comment me-2"></i>Keterangan
                        </label>
                        <input type="text" class="form-control" name="paket[${paketCount}][keterangan]" placeholder="Optional">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="removePaket(${paketCount})" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    paketCount++;
    calculateTotals(); // update totals after adding
}

function removePaket(id) {
    const element = document.getElementById('paket-' + id);
    if (element) {
        element.remove();
        calculateTotals(); // refresh totals after removal
    }
}
</script>

<!-- Modal Tambah Member -->
<div class="modal fade" id="modalTambahMember" tabindex="-1" aria-labelledby="modalTambahMemberLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahMemberLabel">
                    <i class="fas fa-user-plus me-2"></i>Tambah Member Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahMember">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="modal_nama" class="form-label">Nama Member</label>
                        <input type="text" class="form-control" id="modal_nama" name="nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="modal_alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="modal_alamat" name="alamat" rows="2" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="modal_jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="modal_jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="modal_tlp" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" id="modal_tlp" name="tlp" placeholder="08xxxxxxxxxx" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSaveMember">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Add event listener to add member button
document.addEventListener('DOMContentLoaded', function() {
    const addMemberBtn = document.querySelector('a[href="{{ route("kasir.member.create") }}"]');
    if (addMemberBtn) {
        addMemberBtn.addEventListener('click', function(e) {
            e.preventDefault();
            new bootstrap.Modal(document.getElementById('modalTambahMember')).show();
        });
    }
    
    // Save member from modal
    document.getElementById('btnSaveMember').addEventListener('click', function() {
        const form = document.getElementById('formTambahMember');
        const formData = new FormData(form);
        
        fetch('{{ route("kasir.member.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('modalTambahMember')).hide();
                
                // Reset form
                form.reset();
                
                // Add new member to select
                const select = document.getElementById('id_member');
                const option = document.createElement('option');
                option.value = data.member.id;
                option.textContent = data.member.nama + ' - ' + data.member.tlp;
                option.selected = true;
                select.appendChild(option);
                
                // Show success message
                showAlert(data.message, 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Terjadi kesalahan saat menyimpan member', 'danger');
        });
    });
});

function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const cardBody = document.querySelector('.card-body');
    cardBody.insertBefore(alertDiv, cardBody.firstChild);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// calculation logic for totals
function formatCurrency(value) {
    return value.toLocaleString('id-ID');
}

function calculateTotals() {
    try {
        let totalHarga = 0;
        const items = document.querySelectorAll('.paket-item');
        items.forEach(item => {
            const select = item.querySelector('select[name$="[id_paket]"]');
            const qtyInput = item.querySelector('input[name$="[qty]"]');
            if (select && select.value && qtyInput && qtyInput.value) {
                const harga = parseFloat(select.selectedOptions[0]?.dataset.harga) || 0;
                const qty = parseFloat(qtyInput.value) || 0;
                totalHarga += harga * qty;
            }
        });

        const biayaTambahan = parseFloat(document.getElementById('biaya_tambahan')?.value) || 0;
        const diskonPercent = parseFloat(document.getElementById('diskon')?.value) || 0;
        const pajakPercent = parseFloat(document.getElementById('pajak')?.value) || 0;

        const diskonAmount = (totalHarga * diskonPercent) / 100;
        const subtotalAfterDiskon = totalHarga - diskonAmount;
        const pajakAmount = (subtotalAfterDiskon * pajakPercent) / 100;
        const totalPembayaran = subtotalAfterDiskon + pajakAmount + biayaTambahan;

        document.getElementById('totalHarga').textContent = 'Rp ' + formatCurrency(totalHarga);
        document.getElementById('totalPembayaran').textContent = 'Rp ' + formatCurrency(totalPembayaran);
        console.log('calculateTotals executed', { totalHarga, totalPembayaran });
        const debugEl = document.getElementById('debug-output');
        if (debugEl) {
            debugEl.textContent = `items=${items.length} totalHarga=${totalHarga} totalPembayaran=${totalPembayaran}`;
        }
    } catch (err) {
        console.error('calculateTotals error', err);
    }
}

// event listeners to update totals
document.addEventListener('input', function(e) {
    // match any input with name containing [qty]
    if (e.target.matches('input[name$="[qty]"]') || 
        e.target.matches('#biaya_tambahan') || 
        e.target.matches('#diskon') || 
        e.target.matches('#pajak')) {
        console.log('input event fired on', e.target.name || e.target.id);
        calculateTotals();
    }
});

document.addEventListener('change', function(e) {
    // match any select with name containing [id_paket]
    if (e.target.matches('select[name$="[id_paket]"]') || 
        e.target.matches('#biaya_tambahan') || 
        e.target.matches('#diskon') || 
        e.target.matches('#pajak')) {
        console.log('change event fired on', e.target.name || e.target.id);
        calculateTotals();
    }
});

// recalc once DOM is ready
if (document.readyState !== 'loading') {
    calculateTotals();
} else {
    document.addEventListener('DOMContentLoaded', calculateTotals);
}
</script>
@endsection
