<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoomApplication>
 */
class RoomApplicationFactory extends Factory
{
    public function definition(): array
    {
        $duration = fake()->numberBetween(1, 6);
        $price = 1500000;

        return [
            'user_id' => User::factory()->penyewa(),
            'room_id' => Room::factory(),
            'application_date' => now(),
            'start_date' => now()->addDays(3)->toDateString(),
            'duration_months' => $duration,
            'total_price' => $price * $duration,
            'status' => RoomApplication::STATUS_PENDING,
            'notes' => null,
        ];
    }
}
