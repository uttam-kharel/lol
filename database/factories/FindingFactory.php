<?php

namespace Database\Factories;

use App\Models\Sample;
use App\Models\TestParameter;
use Illuminate\Database\Eloquent\Factories\Factory;

class FindingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sample_id' => Sample::factory(),
            'test_parameter_id' => TestParameter::factory(),
            'result_value' => (string) fake()->randomFloat(2, 0, 100),
            'flag' => fake()->randomElement(['Normal', 'High', 'Low']),
        ];
    }
}
