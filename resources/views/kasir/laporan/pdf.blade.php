<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }
        .summary {
            margin-bottom: 20px;
            background: #f5f5f5;
            padding: 10px;
            border-radius: 4px;
        }
        .summary-row {
            display: inline-block;
            width: 24%;
            margin-right: 1%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            text-align: center;
        }
        .summary-row strong {
            display: block;
            font-size: 14px;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #5e72e4;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Transaksi</h2>
        <p>Generated: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div class="summary-row">
            <p>Total Transaksi</p>
            <strong>{{ $totalTransaksi }}</strong>
        </div>
        <div class="summary-row">
            <p>Total Omzet</p>
            <strong>Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-row">
            <p>Sudah Bayar</p>
            <strong>Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-row">
            <p>Belum Bayar</p>
            <strong>Rp {{ number_format($totalOmzet - $totalBayar, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No Invoice</th>
                <th>Tanggal</th>
                <th>Member</th>
                <th>Status</th>
                <th class="text-right">Total</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $transaksi)
            <tr>
                <td>{{ $transaksi->kode_invoice }}</td>
                <td>{{ $transaksi->tgl->format('d/m/Y H:i') }}</td>
                <td>{{ $transaksi->member->nama }}</td>
                <td>{{ $transaksi->getStatusInfo()['label'] }}</td>
                <td class="text-right">
                    Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) - ($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) * ($transaksi->diskon / 100)) + $transaksi->biaya_tambahan + $transaksi->pajak, 0, ',', '.') }}
                </td>
                <td>{{ $transaksi->dibayar === 'yes' ? 'Lunas' : 'Belum Bayar' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis. Silakan hubungi admin jika ada pertanyaan.</p>
    </div>
</body>
</html>
