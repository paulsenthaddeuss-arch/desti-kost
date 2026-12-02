<?php

namespace App\Policies;

use App\Models\Kos;
use App\Models\User;

class KosPolicy
{
    public function view(User $user, Kos $kos): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Kos $kos): bool
    {
        return $user->isAdmin();
    }
}
