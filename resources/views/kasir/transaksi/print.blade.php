<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaksi->kode_invoice }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            line-height: 1.6;
            background: #f5f5f5;
        }

        @media print {
            body {
                background: white;
            }
            .print-btn {
                display: none;
            }
            .struk-container {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
                page-break-after: avoid;
            }
        }

        .page-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: #f5f5f5;
        }

        .struk-container {
            width: 320px;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 11px;
            color: #666;
            margin: 2px 0;
        }

        .divider {
            border-bottom: 2px dashed #333;
            margin: 10px 0;
        }

        .divider-line {
            border-bottom: 1px solid #999;
            margin: 8px 0;
        }

        .section-title {
            font-weight: bold;
            font-size: 12px;
            margin-top: 10px;
            margin-bottom: 5px;
            text-decoration: underline;
        }

        .invoice-info {
            font-size: 11px;
            margin-bottom: 5px;
        }

        .invoice-info strong {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin: 10px 0;
        }

        table th {
            text-align: left;
            font-weight: bold;
            padding: 5px 0;
            border-bottom: 1px solid #999;
            font-size: 10px;
        }

        table td {
            padding: 5px 0;
            border-bottom: 1px dotted #ccc;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            border-top: 1px solid #999;
            border-bottom: 2px solid #999;
            padding: 5px 0 !important;
        }

        .summary-table {
            width: 100%;
            font-size: 11px;
            margin: 10px 0;
        }

        .summary-table tr td {
            padding: 3px 0;
            border-bottom: none;
        }

        .summary-table .label {
            width: 60%;
        }

        .summary-table .value {
            text-align: right;
            font-weight: bold;
        }

        .final-total {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            padding: 10px 0;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 15px;
            border-top: 2px dashed #333;
            padding-top: 10px;
            color: #666;
        }

        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #5e72e4;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-btn:hover {
            background: #4c63d2;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            background: #11cdef;
            color: white;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .payment-badge {
            display: inline-block;
            padding: 2px 6px;
            background: #2dce89;
            color: white;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .payment-badge.unpaid {
            background: #f5365c;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="struk-container">
            <!-- Header -->
            <div class="header">
                <h2>🧺 LaundryX</h2>
                <p>{{ $transaksi->outlet->nama }}</p>
                <p>{{ $transaksi->outlet->alamat ?? 'Alamat tidak tersedia' }}</p>
                <p>Telp: {{ $transaksi->outlet->telp ?? '-' }}</p>
            </div>

            <!-- Invoice Info -->
            <div class="invoice-info">
                <p><strong>Invoice:</strong> {{ $transaksi->kode_invoice }}</p>
                <p><strong>Tanggal:</strong> {{ $transaksi->tgl->format('d/m/Y H:i') }}</p>
                <p><strong>Member:</strong> {{ $transaksi->member->nama }}</p>
                <p><strong>Kasir:</strong> {{ $transaksi->user->nama }}</p>
            </div>

            <div class="divider"></div>

            <!-- Items -->
            <div class="section-title">DETAIL LAYANAN</div>
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->detailTransaksis as $detail)
                    <tr>
                        <td>{{ $detail->paket->nama }}</td>
                        <td class="text-right">{{ $detail->qty }}</td>
                        <td class="text-right">Rp {{ number_format($detail->paket->harga, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($detail->paket->harga * $detail->qty, 0, ',', '.') }}</td>
                    </tr>
                    @if($detail->keterangan)
                    <tr>
                        <td colspan="4" style="font-size: 9px; color: #999; padding-top: 0;">
                            Keterangan: {{ $detail->keterangan }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>

            <div class="divider-line"></div>

            <!-- Summary -->
            <table class="summary-table">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td class="value">Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }), 0, ',', '.') }}</td>
                </tr>
                @if($transaksi->diskon > 0)
                <tr>
                    <td class="label">Diskon ({{ $transaksi->diskon }}%):</td>
                    <td class="value">- Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) * ($transaksi->diskon / 100), 0, ',', '.') }}</td>
                </tr>
                @endif
                @if($transaksi->biaya_tambahan > 0)
                <tr>
                    <td class="label">Biaya Tambahan:</td>
                    <td class="value">+ Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if($transaksi->pajak > 0)
                <tr>
                    <td class="label">Pajak:</td>
                    <td class="value">+ Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</td>
                </tr>
                @endif
            </table>

            <div class="divider"></div>

            <!-- Total -->
            <div class="final-total">
                Rp {{ number_format($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) - ($transaksi->detailTransaksis->sum(function($d) { return $d->paket->harga * $d->qty; }) * ($transaksi->diskon / 100)) + $transaksi->biaya_tambahan + $transaksi->pajak, 0, ',', '.') }}
            </div>

            <!-- Status & Payment -->
            <div class="invoice-info" style="text-align: center; margin: 10px 0;">
                <p>
                    Status: <span class="status-badge">
                        @if($transaksi->status === 'baru')
                            🆕 BARU
                        @elseif($transaksi->status === 'proses')
                            ⏳ PROSES
                        @elseif($transaksi->status === 'selesai')
                            ✅ SELESAI
                        @else
                            {{ ucfirst($transaksi->status) }}
                        @endif
                    </span>
                </p>
                <p style="margin-top: 5px;">
                    Bayar: <span class="payment-badge {{ $transaksi->dibayar !== 'yes' ? 'unpaid' : '' }}">
                        {{ $transaksi->dibayar === 'yes' ? '✓ LUNAS' : '✗ BELUM BAYAR' }}
                    </span>
                </p>
                @if($transaksi->dibayar === 'yes' && $transaksi->tgl_bayar)
                <p style="font-size: 10px; margin-top: 5px;">
                    Tgl Bayar: {{ $transaksi->tgl_bayar->format('d/m/Y') }}
                </p>
                @endif
            </div>

            <div class="divider"></div>

            <!-- Footer -->
            <div class="footer">
                <p>Batas Waktu Pengambilan:</p>
                <p><strong>{{ $transaksi->batas_waktu->format('d/m/Y H:i') }}</strong></p>
                <p style="margin-top: 10px;">Terima kasih telah menggunakan layanan kami!</p>
                <p style="margin-top: 5px; font-size: 9px;">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Struk
    </button>

    <script>
        // Auto print on load (optional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>
