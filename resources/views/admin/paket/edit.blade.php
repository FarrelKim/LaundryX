@extends('layouts.app')

@section('title', 'Edit Paket')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-0">
            <i class="fas fa-box me-2"></i>Edit Paket
        </h1>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clipboard me-2"></i>Formulir Edit Paket Layanan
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

            <form action="{{ route('admin.paket.update', $paket) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Outlet -->
                <div class="mb-3">
                    <label for="id_outlet" class="form-label">
                        <i class="fas fa-store me-2"></i>Outlet
                    </label>
                    <select class="form-select @error('id_outlet') is-invalid @enderror" 
                            id="id_outlet" name="id_outlet" required>
                        <option value="">-- Pilih Outlet --</option>
                        @foreach($outlets as $outlet)
                        <option value="{{ $outlet->id }}" {{ old('id_outlet', $paket->id_outlet) === (string)$outlet->id ? 'selected' : '' }}>
                            {{ $outlet->nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_outlet')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jenis -->
                <div class="mb-3">
                    <label for="jenis" class="form-label">
                        <i class="fas fa-tag me-2"></i>Jenis Paket
                    </label>
                    <select class="form-select @error('jenis') is-invalid @enderror" 
                            id="jenis" name="jenis" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="kiloan" {{ old('jenis', $paket->jenis) === 'kiloan' ? 'selected' : '' }}>📦 Kiloan</option>
                        <option value="selimut" {{ old('jenis', $paket->jenis) === 'selimut' ? 'selected' : '' }}>🛏️ Selimut</option>
                        <option value="bed_cover" {{ old('jenis', $paket->jenis) === 'bed_cover' ? 'selected' : '' }}>🛏️ Bed Cover</option>
                        <option value="kaos" {{ old('jenis', $paket->jenis) === 'kaos' ? 'selected' : '' }}>👕 Kaos</option>
                        <option value="tain" {{ old('jenis', $paket->jenis) === 'tain' ? 'selected' : '' }}>👖 Tain</option>
                    </select>
                    @error('jenis')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Paket -->
                <div class="mb-3">
                    <label for="nama_paket" class="form-label">
                        <i class="fas fa-heading me-2"></i>Nama Paket
                    </label>
                    <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" 
                           id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" required>
                    @error('nama_paket')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label for="harga" class="form-label">
                        <i class="fas fa-money-bill-wave me-2"></i>Harga (Rp)
                    </label>
                    <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                           id="harga" name="harga" value="{{ old('harga', $paket->harga) }}" required min="1">
                    @error('harga')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
