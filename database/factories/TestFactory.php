<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word() . ' Test',
            'unit' => fake()->randomElement(['mg/dL', 'g/dL', 'IU/L', 'mmol/L']),
            'method' => fake()->randomElement(['Colorimetric', 'Turbidimetric', 'ELISA']),
            'default_price' => fake()->randomFloat(2, 50, 5000),
        ];
    }
}
