<?php

namespace App\Policies;

use App\Models\Rental;
use App\Models\User;

class RentalPolicy
{
    public function view(User $user, Rental $rental): bool
    {
        return $rental->user_id === $user->id || $user->isAdmin();
    }

    public function manageByAdmin(User $user, Rental $rental): bool
    {
        return $user->isAdmin();
    }
}
