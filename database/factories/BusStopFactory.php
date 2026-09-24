<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BusStopFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->streetName(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'is_end' => false,
        ];
    }
}
