<?php

namespace App\Policies;

use App\Models\Penghuni;
use App\Models\User;

class PenghuniPolicy
{
    private function owns(User $user, Penghuni $penghuni): bool
    {
        return $user->isAdmin() || $penghuni->kamar?->kos?->owner_id === $user->id;
    }

    public function view(User $user, Penghuni $penghuni): bool
    {
        return $this->owns($user, $penghuni);
    }

    public function update(User $user, Penghuni $penghuni): bool
    {
        return $this->owns($user, $penghuni);
    }

    public function delete(User $user, Penghuni $penghuni): bool
    {
        return $this->owns($user, $penghuni);
    }
}
