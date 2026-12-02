<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

class TransaksiPolicy
{
    private function owns(User $user, Transaksi $transaksi): bool
    {
        return $user->isAdmin()
            || $transaksi->kamar?->kos?->owner_id === $user->id
            || $transaksi->penghuni?->user_id === $user->id;
    }

    public function view(User $user, Transaksi $transaksi): bool
    {
        return $this->owns($user, $transaksi);
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        return $user->isAdmin() || $transaksi->kamar?->kos?->owner_id === $user->id;
    }

    public function delete(User $user, Transaksi $transaksi): bool
    {
        return $user->isAdmin() || $transaksi->kamar?->kos?->owner_id === $user->id;
    }
}
