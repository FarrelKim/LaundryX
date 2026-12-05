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

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-edit me-2"></i>Edit Transaksi - {{ $transaksi->kode_invoice }}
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

            <form action="{{ route('admin.transaksi.update', $transaksi) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section 1: Basic Info -->
                <div class="mb-4">
                    <h6 class="mb-3 text-muted">
                        <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_member" class="form-label">
                                <i class="fas fa-user me-2"></i>Customer
                            </label>
                            <input type="hidden" name="id_member" value="{{ $transaksi->id_member }}">
                            <input type="text" class="form-control" value="{{ optional($transaksi->member)->nama ?? '-' }}" disabled>
                            @error('id_member')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-tasks me-2"></i>Status
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="menunggu" {{ $transaksi->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="dalam_antrian" {{ $transaksi->status == 'dalam_antrian' ? 'selected' : '' }}>Dalam Antrian</option>
                                <option value="sedang_diproses" {{ $transaksi->status == 'sedang_diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="siap_ambil" {{ $transaksi->status == 'siap_ambil' ? 'selected' : '' }}>Siap Ambil</option>
                                <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dibayar" class="form-label">
                                <i class="fas fa-money-bill me-2"></i>Status Pembayaran
                            </label>
                            <select class="form-select @error('dibayar') is-invalid @enderror" 
                                    id="dibayar" name="dibayar" required>
                                <option value="no" {{ $transaksi->dibayar == 'no' ? 'selected' : '' }}>Belum Dibayar</option>
                                <option value="yes" {{ $transaksi->dibayar == 'yes' ? 'selected' : '' }}>Sudah Dibayar</option>
                                <option value="belum_dibayar" {{ $transaksi->dibayar == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            </select>
                            @error('dibayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tgl_bayar" class="form-label">
                                <i class="fas fa-calendar-check me-2"></i>Tanggal Bayar
                            </label>
                            <input type="datetime-local" class="form-control @error('tgl_bayar') is-invalid @enderror" 
                                   id="tgl_bayar" name="tgl_bayar" 
                                   value="{{ $transaksi->tgl_bayar ? $transaksi->tgl_bayar->format('Y-m-d\TH:i') : '' }}">
                            @error('tgl_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.transaksi.show', $transaksi) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection