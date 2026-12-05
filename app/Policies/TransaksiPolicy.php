<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

class TransaksiPolicy
{
    public function view(User $user, Transaksi $transaksi): bool
    {
        // Admin dapat view semua transaksi
        if ($user->role === 'admin') {
            return true;
        }
        return $user->id_outlet === $transaksi->id_outlet;
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        // Admin dapat update semua transaksi
        if ($user->role === 'admin') {
            return true;
        }
        return $user->id_outlet === $transaksi->id_outlet;
    }

    public function delete(User $user, Transaksi $transaksi): bool
    {
        // Admin dapat delete semua transaksi
        if ($user->role === 'admin') {
            return true;
        }
        return $user->id_outlet === $transaksi->id_outlet;
    }
}
