@extends('layouts.app')

@section('title', 'Edit Outlet')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-0">
            <i class="fas fa-store me-2"></i>Edit Outlet
        </h1>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clipboard me-2"></i>Formulir Edit Outlet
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

            <form action="{{ route('admin.outlet.update', $outlet) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label">
                        <i class="fas fa-store me-2"></i>Nama Outlet
                    </label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" name="nama" value="{{ old('nama', $outlet->nama) }}" required>
                    @error('nama')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Payment Information Section -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Informasi Pembayaran
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Jenis Bank -->
                            <div class="col-md-6 mb-3">
                                <label for="bank_name" class="form-label">
                                    <i class="fas fa-university me-2"></i>Jenis Bank
                                </label>
                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                       name="bank_name" id="bank_name" 
                                       placeholder="contoh: BCA, Mandiri, BNI"
                                       value="{{ old('bank_name', $outlet->bank_name) }}">
                                @error('bank_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No. Rekening -->
                            <div class="col-md-6 mb-3">
                                <label for="bank_account_number" class="form-label">
                                    <i class="fas fa-credit-card me-2"></i>No. Rekening
                                </label>
                                <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror" 
                                       name="bank_account_number" id="bank_account_number" 
                                       placeholder="contoh: 1234567890"
                                       value="{{ old('bank_account_number', $outlet->bank_account_number) }}">
                                @error('bank_account_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Atas Nama -->
                            <div class="col-md-12 mb-3">
                                <label for="bank_account_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Atas Nama (Nama Pemilik Rekening)
                                </label>
                                <input type="text" class="form-control @error('bank_account_name') is-invalid @enderror" 
                                       name="bank_account_name" id="bank_account_name" 
                                       placeholder="Nama pemilik rekening"
                                       value="{{ old('bank_account_name', $outlet->bank_account_name) }}">
                                @error('bank_account_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- QRIS QR Code -->
                            <div class="col-md-12 mb-3">
                                <label for="qris_qr_url" class="form-label">
                                    <i class="fas fa-qrcode me-2"></i>Kode QR QRIS
                                </label>
                                <input type="url" class="form-control @error('qris_qr_url') is-invalid @enderror" 
                                       name="qris_qr_url" id="qris_qr_url" 
                                       placeholder="https://example.com/qr-code.jpg"
                                       value="{{ old('qris_qr_url', $outlet->qris_qr_url) }}">
                                <small class="text-muted d-block mt-2">
                                    Masukkan URL lengkap dari gambar QR Code QRIS (contoh: https://example.com/qrcode.jpg)
                                </small>
                                @if($outlet->qris_qr_url)
                                <div class="mt-3">
                                    <small class="text-muted d-block mb-2">Preview QR Code saat ini:</small>
                                    <img src="{{ $outlet->qris_qr_url }}" alt="QRIS QR Code" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                </div>
                                @endif
                                @error('qris_qr_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label for="alamat" class="form-label">
                        <i class="fas fa-map-marker-alt me-2"></i>Alamat
                    </label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3" required>{{ old('alamat', $outlet->alamat) }}</textarea>
                    @error('alamat')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label for="tlp" class="form-label">
                        <i class="fas fa-phone me-2"></i>Nomor Telepon
                    </label>
                    <input type="text" class="form-control @error('tlp') is-invalid @enderror" 
                           id="tlp" name="tlp" value="{{ old('tlp', $outlet->tlp) }}" placeholder="08xxxxxxxxxx" required>
                    @error('tlp')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('admin.outlet.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
