<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_PENYEWA,
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'is_verified' => true,
            'verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_ADMIN,
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    public function pemilik(bool $verified = true): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_PEMILIK,
            'is_verified' => $verified,
            'verified_at' => $verified ? now() : null,
        ]);
    }

    public function penyewa(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_PENYEWA,
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
