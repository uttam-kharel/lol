<?php

namespace Database\Factories;

use App\Models\LabOrder;
use App\Models\Test;
use Illuminate\Database\Eloquent\Factories\Factory;

class SampleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lab_order_id' => LabOrder::factory(),
            'test_id' => Test::factory(),
            'specimen_type' => fake()->randomElement(['Blood', 'Serum', 'Urine', 'Plasma']),
            'status' => 'Pending',
            'is_stat' => false,
        ];
    }
}
