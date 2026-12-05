<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'tb_notifikasi';
    protected $fillable = ['tipe', 'pesan', 'status', 'id_transaksi', 'id_member', 'id_user', 'dibaca_at'];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'dibaca_at' => 'datetime',
    ];

    // Relationships
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    // Methods
    public function markAsRead()
    {
        $this->update([
            'status' => 'read',
            'dibaca_at' => now()
        ]);
    }

    public function getTipeInfo()
    {
        $info = [
            'belum_bayar' => [
                'label' => 'Belum Bayar',
                'icon' => '💳',
                'color' => 'danger',
            ],
            'promo' => [
                'label' => 'Promo',
                'icon' => '🎉',
                'color' => 'success',
            ],
            'reminder' => [
                'label' => 'Reminder',
                'icon' => '🔔',
                'color' => 'warning',
            ],
            'batas_waktu' => [
                'label' => 'Batas Waktu',
                'icon' => '⏰',
                'color' => 'danger',
            ],
        ];

        return $info[$this->tipe] ?? ['label' => 'Info', 'icon' => 'ℹ️', 'color' => 'info'];
    }
}
