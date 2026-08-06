<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class LabOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lab_no' => 'L' . now()->format('y') . str_pad((string) fake()->unique()->randomNumber(5), 5, '0', STR_PAD_LEFT),
            'patient_id' => Patient::factory(),
            'referred_by' => fake()->name(),
            'patient_type' => 'OP',
        ];
    }
}
