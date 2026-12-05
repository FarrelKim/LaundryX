<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiExport implements FromCollection, WithHeadings, WithStyles
{
    protected $transaksis;

    public function __construct($transaksis)
    {
        $this->transaksis = $transaksis;
    }

    public function collection()
    {
        return $this->transaksis->map(function($transaksi) {
            $subtotal = $transaksi->detailTransaksis->sum(function($d) {
                return $d->paket->harga * $d->qty;
            });
            
            $total = $subtotal - ($subtotal * $transaksi->diskon / 100) + $transaksi->biaya_tambahan + $transaksi->pajak;

            return [
                'No Invoice' => $transaksi->kode_invoice,
                'Tanggal' => $transaksi->tgl->format('d/m/Y H:i'),
                'Member' => $transaksi->member->nama,
                'Status' => $this->getStatusLabel($transaksi->status),
                'Subtotal' => $subtotal,
                'Diskon %' => $transaksi->diskon,
                'Diskon Rp' => round($subtotal * $transaksi->diskon / 100),
                'Biaya Tambahan' => $transaksi->biaya_tambahan,
                'Pajak' => $transaksi->pajak,
                'Total' => $total,
                'Dibayar' => $transaksi->dibayar === 'yes' ? 'Lunas' : 'Belum Bayar',
                'Kasir' => $transaksi->user->nama,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No Invoice',
            'Tanggal',
            'Member',
            'Status',
            'Subtotal',
            'Diskon %',
            'Diskon Rp',
            'Biaya Tambahan',
            'Pajak',
            'Total',
            'Dibayar',
            'Kasir',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '5E72E4']], 'font' => ['color' => ['rgb' => 'FFFFFF']]],
        ];
    }

    private function getStatusLabel($status)
    {
        $statuses = [
            'menunggu' => 'Menunggu',
            'dalam_antrian' => 'Dalam Antrian',
            'sedang_diproses' => 'Sedang Diproses',
            'siap_ambil' => 'Siap Ambil',
            'diambil' => 'Diambil'
        ];

        return $statuses[$status] ?? ucfirst($status);
    }
}
