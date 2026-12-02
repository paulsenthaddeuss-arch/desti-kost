<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kos_id' => Kos::factory(),
            'room_number' => fake()->unique()->bothify('K-##?'),
            'type' => fake()->randomElement(['Standard', 'Deluxe AC', 'VIP']),
            'price' => fake()->randomElement([900000, 1200000, 1500000, 1850000, 2200000]),
            'status' => Room::STATUS_TERSEDIA,
            'description' => fake()->sentence(10),
            'photo' => null,
        ];
    }
}
