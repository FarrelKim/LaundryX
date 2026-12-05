<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Detail Pesanan - {{ $order->kode_order }}</h3>
    <p>Member: {{ $order->member->nama }}</p>
    <p>Outlet: {{ $order->outlet->nama }}</p>
    <p>Total: Rp {{ number_format($order->total_pembayaran ?? 0,0,',','.') }}</p>
    <a href="{{ route('order-simple.index') }}" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>
