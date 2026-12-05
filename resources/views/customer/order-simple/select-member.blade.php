<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pilih Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Pilih Member & Outlet</h3>
    <form method="POST" action="{{ route('order-simple.start') }}">
        @csrf

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Outlet</label>
            <select name="id_outlet" class="form-select" required>
                @foreach($outlets as $o)
                    <option value="{{ $o->id }}">{{ $o->nama }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Mulai Pesan</button>
    </form>
</div>
</body>
</html>
