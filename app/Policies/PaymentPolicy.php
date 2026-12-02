<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function verify(User $user, Payment $payment): bool
    {
        return $user->isAdmin();
    }

    public function pay(User $user, Payment $payment): bool
    {
        return $payment->user_id === $user->id;
    }
}
