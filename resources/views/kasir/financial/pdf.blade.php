<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .header h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 11px;
            margin-bottom: 3px;
        }
        
        .info-box {
            margin-bottom: 15px;
            font-size: 11px;
        }
        
        .summary-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .summary-title {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 8px;
            background-color: #f0f0f0;
            padding: 5px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .summary-card {
            border: 1px solid #ddd;
            padding: 8px;
            background-color: #fafafa;
        }
        
        .summary-card label {
            font-weight: bold;
            font-size: 10px;
            color: #666;
            display: block;
            margin-bottom: 3px;
        }
        
        .summary-card .value {
            font-weight: bold;
            font-size: 13px;
            color: #000;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        table thead {
            background-color: #333;
            color: white;
        }
        
        table th {
            padding: 6px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #ddd;
        }
        
        table td {
            padding: 5px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-row {
            background-color: #e8e8e8;
            font-weight: bold;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .daily-section {
            margin-top: 20px;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2>{{ $outlet->nama ?? 'Laporan Keuangan' }}</h2>
        <p><strong>Laporan Keuangan Bulanan</strong></p>
        <p>Periode: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</p>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-title">RINGKASAN KEUANGAN</div>
        <div class="summary-grid">
            <div class="summary-card">
                <label>Total Transaksi</label>
                <div class="value">{{ $summary['total_transaksi'] }}</div>
            </div>
            <div class="summary-card">
                <label>Total Omzet</label>
                <div class="value">Rp {{ number_format($summary['total_omzet'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <label>Total Diskon</label>
                <div class="value">- Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <label>Total Pajak</label>
                <div class="value">Rp {{ number_format($summary['total_pajak'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <label>Biaya Tambahan</label>
                <div class="value">Rp {{ number_format($summary['total_biaya_tambahan'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <label>Net Profit</label>
                <div class="value" style="color: #27ae60;">Rp {{ number_format($summary['total_net_profit'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Daily Breakdown -->
    @if(count($dailyBreakdown) > 0)
    <div class="summary-section">
        <div class="summary-title">RINGKASAN HARIAN</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">Tanggal</th>
                    <th class="text-right">Transaksi</th>
                    <th class="text-right">Omzet</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Pajak</th>
                    <th class="text-right">Biaya</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyBreakdown as $daily)
                <tr>
                    <td class="text-center">{{ \Carbon\Carbon::parse($daily['date'])->format('d/m/Y') }}</td>
                    <td class="text-right">{{ $daily['count'] }}</td>
                    <td class="text-right">Rp {{ number_format($daily['omzet'], 0, ',', '.') }}</td>
                    <td class="text-right">- Rp {{ number_format($daily['diskon'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($daily['pajak'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($daily['biaya'], 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($daily['total'], 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Transaction Details -->
    @if(count($transaksis) > 0)
    <div class="summary-section">
        <div class="summary-title">DETAIL TRANSAKSI</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">Tgl</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Pajak</th>
                    <th class="text-right">Biaya</th>
                    <th class="text-right">Total</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $transaksi)
                    @php
                        $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                            return $detail->paket->harga * $detail->qty;
                        });
                        $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
                        $subtotalAfterDiskon = $subtotal - $diskonAmount;
                        $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
                        $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;
                    @endphp
                <tr>
                    <td class="text-center">{{ $transaksi->tgl->format('d/m/Y') }}</td>
                    <td>{{ $transaksi->kode_invoice }}</td>
                    <td>{{ $transaksi->member->nama ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $transaksi->diskon }}%</td>
                    <td class="text-right">{{ $transaksi->pajak }}%</td>
                    <td class="text-right">Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                    <td class="text-center">
                        <span style="background-color: 
                            @switch($transaksi->status)
                                @case('menunggu') #ffc107 @break
                                @case('dalam_antrian') #0dcaf0 @break
                                @case('sedang_diproses') #17a2b8 @break
                                @case('siap_ambil') #28a745 @break
                                @case('diambil') #6c757d @break
                                @default #6c757d
                            @endswitch
                        ; color: white; padding: 2px 5px; border-radius: 3px; font-size: 9px;">
                            {{ ucfirst(str_replace('_', ' ', $transaksi->status)) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="summary-section">
        <p style="text-align: center; color: #999;">Tidak ada data transaksi untuk periode ini.</p>
    </div>
    @endif

    <!-- Footer -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; text-align: center; color: #666;">
        <p>Laporan ini dibuat secara otomatis oleh sistem PenjeLundry</p>
        <p>{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
