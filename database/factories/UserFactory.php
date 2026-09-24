<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        return [
            'first_name' => fake()->firstName($gender),
            'last_name' => fake()->lastName($gender),
            'phone' => '7'.fake()->unique()->numberBetween(1111111111, 9999999999),
            'password' => 'password',
        ];
    }

    public function driver(): static
    {
        return $this->afterCreating(
            fn (User $user) => $user->assignRole(UserRole::Driver)
        );
    }

    public function passenger(): static
    {
        return $this->afterCreating(
            fn (User $user) => $user->assignRole(UserRole::Passenger)
        );
    }
}
