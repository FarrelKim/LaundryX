<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $table = 'tb_member';
    protected $guarded = [];

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_member', 'id');
    }

    public function poinHistories(): HasMany
    {
        return $this->hasMany(PoinHistory::class, 'id_member', 'id');
    }

    /**
     * Get tier info dengan benefits
     */
    public function getTierInfo()
    {
        $tiers = [
            'bronze' => [
                'label' => 'Bronze',
                'icon' => '🥉',
                'poin_min' => 0,
                'poin_max' => 999,
                'diskon' => 0,
                'poin_multiplier' => 1,
            ],
            'silver' => [
                'label' => 'Silver',
                'icon' => '🥈',
                'poin_min' => 1000,
                'poin_max' => 4999,
                'diskon' => 5,
                'poin_multiplier' => 1.5,
            ],
            'gold' => [
                'label' => 'Gold',
                'icon' => '🥇',
                'poin_min' => 5000,
                'poin_max' => 9999,
                'diskon' => 10,
                'poin_multiplier' => 2,
            ],
            'platinum' => [
                'label' => 'Platinum',
                'icon' => '💎',
                'poin_min' => 10000,
                'poin_max' => 99999,
                'diskon' => 15,
                'poin_multiplier' => 2.5,
            ],
        ];

        return $tiers[$this->tier] ?? $tiers['bronze'];
    }

    /**
     * Add poin dari transaksi
     */
    public function addPoin($amount, $transaksi_id, $keterangan = null)
    {
        $tierInfo = $this->getTierInfo();
        $poinToAdd = (int)($amount * $tierInfo['poin_multiplier'] / 1000); // 1 poin per 1000 rupiah, dikali multiplier
        
        $this->poin += $poinToAdd;
        $this->updateTier();
        $this->save();

        // Log poin history
        PoinHistory::create([
            'id_member' => $this->id,
            'poin' => $poinToAdd,
            'tipe' => 'earn',
            'keterangan' => $keterangan,
            'id_transaksi' => $transaksi_id,
        ]);

        return $poinToAdd;
    }

    /**
     * Redeem poin
     */
    public function redeemPoin($poin_used, $keterangan = null)
    {
        if ($this->poin < $poin_used) {
            return false;
        }

        $this->poin -= $poin_used;
        $this->save();

        // Log history
        PoinHistory::create([
            'id_member' => $this->id,
            'poin' => -$poin_used,
            'tipe' => 'redeem',
            'keterangan' => $keterangan,
        ]);

        return true;
    }

    /**
     * Auto update tier based on poin
     */
    public function updateTier()
    {
        if ($this->poin >= 10000) {
            $this->tier = 'platinum';
        } elseif ($this->poin >= 5000) {
            $this->tier = 'gold';
        } elseif ($this->poin >= 1000) {
            $this->tier = 'silver';
        } else {
            $this->tier = 'bronze';
        }
    }

    /**
     * Get tier progress (percentage)
     */
    public function getTierProgress()
    {
        $tiers = [
            'bronze' => ['min' => 0, 'max' => 1000],
            'silver' => ['min' => 1000, 'max' => 5000],
            'gold' => ['min' => 5000, 'max' => 10000],
            'platinum' => ['min' => 10000, 'max' => 50000],
        ];

        $currentTier = $tiers[$this->tier];
        $progress = (($this->poin - $currentTier['min']) / ($currentTier['max'] - $currentTier['min'])) * 100;
        
        return min($progress, 100);
    }
}
