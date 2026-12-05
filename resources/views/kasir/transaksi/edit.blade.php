@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-0">
            <i class="fas fa-edit me-2"></i>Edit Transaksi - {{ $transaksi->kode_invoice }}
        </h1>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-2">
                    <i class="fas fa-info-circle me-2"></i>Informasi Transaksi
                </h6>
                <p class="mb-0">
                    <strong>{{ $transaksi->kode_invoice }}</strong> - {{ $transaksi->member->nama }}
                </p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clipboard me-2"></i>Formulir Edit Status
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

            <form action="{{ route('kasir.transaksi.update', $transaksi) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Member Selection (Read-only) -->
                <div class="mb-4">
                    <label for="id_member" class="form-label">
                        <i class="fas fa-user me-2"></i>Member
                    </label>
                    <input type="text" class="form-control" value="{{ $transaksi->member->nama }} - {{ $transaksi->member->tlp }}" readonly>
                    <input type="hidden" name="id_member" value="{{ $transaksi->id_member }}">
                    <!-- <small class="form-text text-muted">Member tidak dapat diubah. Gunakan fitur terpisah jika perlu mengubah member.</small> -->
                </div>

                <!-- Status Selection -->
                <div class="mb-4">
                    <label for="status" class="form-label">
                        <i class="fas fa-tasks me-2"></i>Status Transaksi
                    </label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="menunggu" {{ old('status', $transaksi->status) === 'menunggu' ? 'selected' : '' }}>
                            📋 Menunggu
                        </option>
                        <option value="dalam_antrian" {{ old('status', $transaksi->status) === 'dalam_antrian' ? 'selected' : '' }}>
                            📝 Dalam Antrian
                        </option>
                        <option value="sedang_diproses" {{ old('status', $transaksi->status) === 'sedang_diproses' ? 'selected' : '' }}>
                            ⏳ Sedang Diproses
                        </option>
                        <option value="siap_ambil" {{ old('status', $transaksi->status) === 'siap_ambil' ? 'selected' : '' }}>
                            ✅ Siap Ambil
                        </option>
                        <option value="diambil" {{ old('status', $transaksi->status) === 'diambil' ? 'selected' : '' }}>
                            🚚 Diambil
                        </option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Payment Status Selection -->
                <div class="mb-4">
                    <label for="dibayar" class="form-label">
                        <i class="fas fa-money-bill-wave me-2"></i>Status Pembayaran
                    </label>
                    <select class="form-select @error('dibayar') is-invalid @enderror" 
                            id="dibayar" name="dibayar" required>
                        <option value="">-- Pilih Status Pembayaran --</option>
                        <option value="yes" {{ old('dibayar', $transaksi->dibayar) === 'yes' ? 'selected' : '' }}>
                            ✓ Lunas
                        </option>
                        <option value="no" {{ old('dibayar', $transaksi->dibayar) === 'no' ? 'selected' : '' }}>
                            ⏳ Belum Bayar
                        </option>
                        <option value="belum_dibayar" {{ old('dibayar', $transaksi->dibayar) === 'belum_dibayar' ? 'selected' : '' }}>
                            ✗ Belum Dibayar
                        </option>
                    </select>
                    @error('dibayar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Payment Date (Optional) -->
                <div class="mb-4">
                    <label for="tgl_bayar" class="form-label">
                        <i class="fas fa-calendar-check me-2"></i>Tanggal Pembayaran <small class="text-muted">(Jika Lunas)</small>
                    </label>
                    <input type="datetime-local" class="form-control @error('tgl_bayar') is-invalid @enderror" 
                           id="tgl_bayar" name="tgl_bayar" 
                           value="{{ old('tgl_bayar', $transaksi->tgl_bayar ? $transaksi->tgl_bayar->format('Y-m-d\TH:i') : '') }}">
                    @error('tgl_bayar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
