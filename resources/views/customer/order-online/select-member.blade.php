<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Laundry Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header with Back Button -->
            <div class="text-center mb-5">
                <h1 class="mb-2">
                    <i class="fas fa-shopping-cart me-2"></i>Pesan Laundry Online
                </h1>
                <p class="text-muted">Pesan sekarang dan nikmati layanan jemput & antar gratis</p>
                
                
            </div>

            <!-- Action / Register Link -->
            <div class="mb-3 text-center">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#registerMemberModal">
                    <i class="fas fa-user-plus me-2"></i>Belum punya akun? Daftar Member Baru
                </button>
            </div>

            <!-- Form Card -->
            <div class="card shadow">
                <div class="card-body p-4">
                    <form action="{{ route('customer.order-online.start') }}" method="POST">
                        @csrf

                        @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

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
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        <!-- Pilih Outlet -->
                        <div class="mb-4">
                            <label for="id_outlet" class="form-label fw-bold">
                                <i class="fas fa-store me-2"></i>Pilih Outlet Laundry
                            </label>
                            <select class="form-select form-select-lg @error('id_outlet') is-invalid @enderror" 
                                    id="id_outlet" name="id_outlet" required>
                                <option value="">-- Pilih Outlet --</option>
                                @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ old('id_outlet') == $outlet->id ? 'selected' : '' }}>
                                    {{ $outlet->nama }} - {{ $outlet->alamat }}
                                </option>
                                @endforeach
                            </select>
                            @error('id_outlet')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="mb-4">
                            <label for="phone" class="form-label fw-bold">
                                <i class="fas fa-phone me-2"></i>Nomor Telepon
                            </label>
                            <input type="text" class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i>Masukkan nomor telepon yang sudah terdaftar
                            </small>
                            @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-arrow-right me-2"></i>Lanjutkan Pemesanan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Register Member Modal -->
            <div class="modal fade" id="registerMemberModal" tabindex="-1" aria-labelledby="registerMemberModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('customer.order-online.register-member') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="registerMemberModalLabel">Daftar Member Baru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="tlp" class="form-label">Nomor Telepon</label>
                                    <input type="text" name="tlp" id="tlp" class="form-control @error('tlp') is-invalid @enderror" value="{{ old('phone', session('phone')) }}" required>
                                    @error('tlp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat (opsional)</label>
                                    <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2">{{ old('alamat') }}</textarea>
                                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Daftar Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="row mt-5">
                <div class="col-md-4 text-center mb-3">
                    <div class="p-3">
                        <h5 class="text-primary mb-2">
                            <i class="fas fa-truck me-2"></i>Jemput Gratis
                        </h5>
                        <p class="small text-muted">Kami akan menjemput pakaian Anda</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <div class="p-3">
                        <h5 class="text-primary mb-2">
                            <i class="fas fa-star me-2"></i>Kualitas Terjamin
                        </h5>
                        <p class="small text-muted">Layanan profesional dan berpengalaman</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <div class="p-3">
                        <h5 class="text-primary mb-2">
                            <i class="fas fa-home me-2"></i>Antar ke Rumah
                        </h5>
                        <p class="small text-muted">Kami akan mengantar kembali pakaian Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- removed closeOrderTab button and function to avoid returning to kasir -->
</body>
</html>
