<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryX - Clean Edition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #333;
            font-family: 'Inter', -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-section {
            background: #ffffff;
            padding: 50px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            max-width: 900px;
            margin: auto;
        }
        .logo-icon {
            color: #0d6efd;
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        .feature-box {
            background: #ffffff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
        }
        .feature-box:hover {
            border-color: #0d6efd;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.1);
        }
        .feature-box i {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }
        .btn-primary-blue {
            background-color: #0d6efd;
            border: none;
            padding: 12px 35px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary-blue:hover {
            background-color: #0b5ed7;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }
        .btn-success-green {
            background-color: #198754;
            border: none;
            padding: 12px 35px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-success-green:hover {
            background-color: #157347;
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3);
        }
        .demo-box {
            background: #f1f3f5;
            border-radius: 10px;
            padding: 15px;
            font-size: 0.85rem;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="hero-section text-center">
        <div class="logo-icon">
            <i class="fas fa-soap"></i>
        </div>
        <h1 class="fw-bold mb-2">Laundry<span class="text-primary">X</span></h1>
        <p class="text-muted mb-5">Sistem Pengelolaan Laundry Modern & Terpadu</p>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-chart-pie"></i>
                    <h5 class="fw-bold">Dashboard</h5>
                    <p class="small text-muted mb-0">Pantau statistik bisnis secara real-time.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-user-check"></i>
                    <h5 class="fw-bold">Member</h5>
                    <p class="small text-muted mb-0">Kelola database pelanggan lebih efisien.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <h5 class="fw-bold">Transaksi</h5>
                    <p class="small text-muted mb-0">Catat pesanan & pembayaran dengan mudah.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-shopping-cart"></i>
                    <h5 class="fw-bold">Order Online</h5>
                    <p class="small text-muted mb-0">Pesan laundry online dengan jemput & antar.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-truck"></i>
                    <h5 class="fw-bold">Jemput & Antar</h5>
                    <p class="small text-muted mb-0">Layanan jemput dan antar gratis ke rumah.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-headset"></i>
                    <h5 class="fw-bold">Customer Support</h5>
                    <p class="small text-muted mb-0">Dukungan pelanggan 24/7 untuk kepuasan Anda.</p>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <a href="{{ route('login') }}" class="btn btn-primary btn-primary-blue btn-lg text-white me-2">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
            </a>
            <a href="{{ route('customer.order-online.select-member') }}" class="btn btn-success btn-lg text-white" target="_blank" rel="noopener noreferrer">
                <i class="fas fa-shopping-cart me-2"></i>Pesan Laundry
            </a>
        </div>

        <div class="demo-box d-inline-block">
            <span class="fw-bold text-dark">Akses Demo:</span> 
            Admin: admin | Kasir: kasir | Owner: owner
        </div>
    </div>
</div>

</body>
</html>