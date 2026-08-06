<?php

namespace Database\Factories;

use App\Models\Test;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestParameterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'test_id' => Test::factory(),
            'name' => fake()->word(),
            'unit' => fake()->randomElement(['mg/dL', 'g/dL', 'IU/L', 'mmol/L']),
            'reference_range' => fake()->randomElement(['4.0-11.0', '0.5-1.2', '10-40']),
            'order_index' => fake()->numberBetween(1, 20),
            'is_header' => false,
        ];
    }
}
