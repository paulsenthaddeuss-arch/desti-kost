<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\RoomApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => RoomApplication::factory(),
            'user_id' => User::factory()->penyewa(),
            'invoice_number' => Payment::generateInvoiceNumber(),
            'amount' => 1500000,
            'payment_date' => null,
            'payment_method' => 'transfer_bank',
            'proof_path' => null,
            'status' => Payment::STATUS_UNPAID,
        ];
    }
}
