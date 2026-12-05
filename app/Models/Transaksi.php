<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $guarded = [];

    protected $casts = [
        'tgl' => 'datetime',
        'batas_waktu' => 'datetime',
        'tgl_bayar' => 'datetime',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'id_outlet', 'id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'id_member', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id');
    }

    /**
     * If a transaksi comes from an OrderOnline, link it here
     */
    public function orderOnline(): BelongsTo
    {
        return $this->belongsTo(\App\Models\OrderOnline::class, 'id_order_online', 'id');
    }

    /**
     * Get status display info
     */
    public function getStatusInfo()
    {
        $statuses = [
            'menunggu' => [
                'label' => 'Menunggu',
                'icon' => '🆕',
                'color' => 'info',
                'description' => 'Transaksi baru masuk',
                'order' => 1
            ],
            'dalam_antrian' => [
                'label' => 'Dalam Antrian',
                'icon' => '📋',
                'color' => 'primary',
                'description' => 'Menunggu giliran pengerjaan',
                'order' => 2
            ],
            'sedang_diproses' => [
                'label' => 'Sedang Diproses',
                'icon' => '🔄',
                'color' => 'warning',
                'description' => 'Sedang dalam pengerjaan',
                'order' => 3
            ],
            'siap_ambil' => [
                'label' => 'Siap Ambil',
                'icon' => '✅',
                'color' => 'success',
                'description' => 'Selesai, tunggu customer ambil',
                'order' => 4
            ],
            'diambil' => [
                'label' => 'Diambil',
                'icon' => '🎉',
                'color' => 'dark',
                'description' => 'Transaksi selesai',
                'order' => 5
            ]
        ];

        return $statuses[$this->status] ?? null;
    }

    /**
     * Get available next statuses
     */
    public function getAvailableNextStatuses()
    {
        $transitions = [
            'menunggu' => ['dalam_antrian', 'sedang_diproses'],
            'dalam_antrian' => ['sedang_diproses'],
            'sedang_diproses' => ['siap_ambil'],
            'siap_ambil' => ['diambil'],
            'diambil' => []
        ];

        return $transitions[$this->status] ?? [];
    }

    /**
     * Get progress percentage
     */
    public function getProgressPercentage()
    {
        $statuses = [
            'menunggu' => 20,
            'dalam_antrian' => 40,
            'sedang_diproses' => 60,
            'siap_ambil' => 80,
            'diambil' => 100
        ];

        return $statuses[$this->status] ?? 0;
    }

    /**
     * Get payment status display info
     */
    public function getPaymentStatusInfo()
    {
        return [
            'label' => $this->dibayar === 'yes' ? '✓ Lunas' : '✗ Belum Bayar',
            'icon' => $this->dibayar === 'yes' ? '✓' : '✗',
            'color' => $this->dibayar === 'yes' ? 'success' : 'danger',
            'is_paid' => $this->dibayar === 'yes'
        ];
    }

    /**
     * Sum of harga*qty for each detail. Used in views and calculations.
     *
     * @return float
     */
    public function getSubtotal()
    {
        // eager-loaded relation helps performance
        return $this->detailTransaksis->sum(function ($d) {
            return ($d->paket->harga ?? 0) * ($d->qty ?? 0);
        });
    }

    /**
     * Amount discounted based on diskon percent and subtotal.
     *
     * @return float
     */
    public function getDiskonAmount()
    {
        $subtotal = $this->getSubtotal();
        $percent = $this->diskon ?? 0;
        return ($subtotal * $percent) / 100;
    }

    /**
     * Grand total after diskon, biaya tambahan and pajak.
     *
     * @return float
     */
    public function getTotal()
    {
        $subtotal = $this->getSubtotal();
        $diskon = $this->getDiskonAmount();
        $biaya = $this->biaya_tambahan ?? 0;
        $pajak = $this->pajak ?? 0;
        return ($subtotal - $diskon) + $biaya + $pajak;
    }
}