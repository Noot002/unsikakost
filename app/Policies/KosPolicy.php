<?php

namespace App\Policies;

use App\Models\Kos;
use App\Models\User;

class KosPolicy
{
    public function view(User $user, Kos $kos): bool
    {
        return $kos->isVerified() || $user->isAdmin() || $kos->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isPemilik();
    }

    public function update(User $user, Kos $kos): bool
    {
        return $user->isAdmin() || $kos->owner_id === $user->id;
    }

    public function delete(User $user, Kos $kos): bool
    {
        return $user->isAdmin() || $kos->owner_id === $user->id;
    }
}
