<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class FinancialReportExport implements FromCollection, WithHeadings, WithStyles
{
    protected $transaksis;
    protected $summary;

    public function __construct($transaksis, $summary)
    {
        $this->transaksis = $transaksis;
        $this->summary = $summary;
    }

    public function collection()
    {
        $data = [];

        // Add header info
        $data[] = ['LAPORAN KEUANGAN'];
        $data[] = [];
        $data[] = ['Tanggal', 'Invoice', 'Member', 'Subtotal', 'Diskon (%)', 'Diskon (Rp)', 'Pajak (%)', 'Pajak (Rp)', 'Biaya Tambahan', 'Total'];
        $data[] = [];

        // Add transaction details
        foreach ($this->transaksis as $transaksi) {
            $subtotal = $transaksi->detailTransaksis->sum(function($detail) {
                return $detail->paket->harga * $detail->qty;
            });

            $diskonAmount = ($subtotal * $transaksi->diskon) / 100;
            $subtotalAfterDiskon = $subtotal - $diskonAmount;
            $pajakAmount = ($subtotalAfterDiskon * $transaksi->pajak) / 100;
            $total = $subtotalAfterDiskon + $pajakAmount + $transaksi->biaya_tambahan;

            $data[] = [
                $transaksi->tgl->format('Y-m-d'),
                $transaksi->kode_invoice,
                $transaksi->member->nama,
                $subtotal,
                $transaksi->diskon,
                $diskonAmount,
                $transaksi->pajak,
                $pajakAmount,
                $transaksi->biaya_tambahan,
                $total,
            ];
        }

        // Add summary
        $data[] = [];
        $data[] = ['RINGKASAN'];
        $data[] = ['Total Transaksi', $this->summary['total_transaksi']];
        $data[] = ['Total Omzet', $this->summary['total_omzet']];
        $data[] = ['Total Diskon', $this->summary['total_diskon']];
        $data[] = ['Total Pajak', $this->summary['total_pajak']];
        $data[] = ['Total Biaya Tambahan', $this->summary['total_biaya_tambahan']];
        $data[] = ['TOTAL NET PROFIT', $this->summary['total_net_profit']];

        return collect($data);
    }

    public function headings(): array
    {
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '5E72E4']],
                'font' => ['color' => ['rgb' => 'FFFFFF']],
            ],
            3 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8E8E8']],
            ],
        ];
    }
}
