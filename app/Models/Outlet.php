<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    protected $table = 'tb_outlet';
    protected $guarded = [];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_outlet', 'id');
    }

    public function pakets(): HasMany
    {
        return $this->hasMany(Paket::class, 'id_outlet', 'id');
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_outlet', 'id');
    }
}
