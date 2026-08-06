<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uhid' => 'UHID' . str_pad((string) fake()->unique()->randomNumber(5), 6, '0', STR_PAD_LEFT),
            'name' => fake()->name(),
            'age' => (string) fake()->numberBetween(1, 90),
            'gender' => fake()->randomElement(['M', 'F', 'O']),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'title' => fake()->title(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
        ];
    }
}
