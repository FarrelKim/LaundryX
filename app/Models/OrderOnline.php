<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderOnline extends Model
{
    protected $table = 'order_onlines';
    protected $guarded = [];

    protected $casts = [
        'jadwal_jemput' => 'datetime',
        'jadwal_antar' => 'datetime',
        'tgl_jemput' => 'datetime',
        'tgl_antar' => 'datetime',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'id_member', 'id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'id_outlet', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderOnlineDetail::class, 'id_order_online', 'id');
    }

    /**
     * If this order was converted to a Transaksi, link it here
     */
    public function transaksi(): HasOne
    {
        return $this->hasOne(\App\Models\Transaksi::class, 'id_order_online', 'id');
    }

    /**
     * Generate unique order code
     */
    public static function generateKodeOrder()
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(microtime()), 0, 6));
        return "ORD-{$date}{$random}";
    }

    /**
     * Get status info
     */
    public function getStatusInfo()
    {
        $statuses = [
            'pending' => ['label' => 'Pending', 'color' => 'warning', 'icon' => '⏳'],
            'dikonfirmasi' => ['label' => 'Dikonfirmasi', 'color' => 'info', 'icon' => '✓'],
            'dijemput' => ['label' => 'Dijemput', 'color' => 'primary', 'icon' => '🚗'],
            'sedang_diproses' => ['label' => 'Sedang Diproses', 'color' => 'warning', 'icon' => '⚙️'],
            'siap_diantar' => ['label' => 'Siap Diantar', 'color' => 'info', 'icon' => '📦'],
            'diantar' => ['label' => 'Diantar', 'color' => 'primary', 'icon' => '🚗'],
            'selesai' => ['label' => 'Selesai', 'color' => 'success', 'icon' => '✅'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'color' => 'danger', 'icon' => '❌'],
        ];

        return $statuses[$this->status_order] ?? ['label' => 'Unknown', 'color' => 'secondary'];
    }
}
