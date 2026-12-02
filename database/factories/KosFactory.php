<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kos>
 */
class KosFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Kos '.fake()->unique()->company();

        return [
            'owner_id' => User::factory()->pemilik(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Jakarta Selatan', 'Bandung', 'Yogyakarta', 'Surabaya', 'Depok']),
            'description' => fake()->paragraph(2),
            'gender_type' => fake()->randomElement(['putra', 'putri', 'campur']),
            'photo' => null,
            'is_active' => true,
        ];
    }
}
