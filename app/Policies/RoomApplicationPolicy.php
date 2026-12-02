<?php

namespace App\Policies;

use App\Models\RoomApplication;
use App\Models\User;

class RoomApplicationPolicy
{
    public function manage(User $user, RoomApplication $application): bool
    {
        return $user->isAdmin();
    }

    public function viewByTenant(User $user, RoomApplication $application): bool
    {
        return $application->user_id === $user->id;
    }
}
