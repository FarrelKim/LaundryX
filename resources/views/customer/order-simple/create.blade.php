<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Buat Pesanan Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Buat Pesanan untuk {{ $member->nama }}</h3>
    <form method="POST" action="{{ route('order-simple.store') }}">
        @csrf
        <input type="hidden" name="id_member" value="{{ $member->id }}">
        <input type="hidden" name="id_outlet" value="{{ $outlet->id }}">

        <div class="mb-3">
            <label class="form-label">Alamat pengiriman</label>
            <textarea name="alamat_pengiriman" class="form-control" required>{{ old('alamat_pengiriman') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Jadwal jemput</label>
            <input type="datetime-local" name="jadwal_jemput" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Metode pembayaran</label>
            <select name="metode_pembayaran" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>
        </div>

        <h5>Item</h5>
        <div id="items">
            <div class="row mb-2 item-row">
                <div class="col-6">
                    <select name="paket_id[]" class="form-select" required>
                        @foreach($pakets as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_paket }} (Rp {{ number_format($p->harga,0,',','.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <input name="berat[]" type="number" step="0.1" min="0.1" class="form-control" required placeholder="Berat">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger btn-remove">-</button>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <button type="button" id="addItem" class="btn btn-secondary">Tambah Item</button>
        </div>

        <button class="btn btn-success">Buat Pesanan</button>
    </form>
</div>

<script>
document.getElementById('addItem').addEventListener('click', function(){
    const container = document.getElementById('items');
    const row = container.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('input').forEach(i=>i.value='');
    container.appendChild(row);
});
document.addEventListener('click', function(e){
    if(e.target.classList.contains('btn-remove')){
        const row = e.target.closest('.item-row');
        if(document.querySelectorAll('.item-row').length>1) row.remove();
    }
});
</script>
</body>
</html>
