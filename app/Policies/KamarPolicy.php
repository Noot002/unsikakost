<?php

namespace App\Policies;

use App\Models\Kamar;
use App\Models\User;

class KamarPolicy
{
    private function owns(User $user, Kamar $kamar): bool
    {
        return $user->isAdmin() || $kamar->kos?->owner_id === $user->id;
    }

    public function view(User $user, Kamar $kamar): bool
    {
        return $this->owns($user, $kamar);
    }

    public function update(User $user, Kamar $kamar): bool
    {
        return $this->owns($user, $kamar);
    }

    public function delete(User $user, Kamar $kamar): bool
    {
        return $this->owns($user, $kamar);
    }
}
