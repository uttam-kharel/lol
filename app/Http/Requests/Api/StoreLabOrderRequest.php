<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreLabOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'uhid' => ['required', 'string', 'exists:patients,uhid'],
            'test_ids' => ['required', 'array', 'min:1'],
            'test_ids.*' => ['required', 'integer', 'exists:tests,id'],
            'referred_by' => ['nullable', 'string', 'max:255'],
            'patient_type' => ['nullable', 'string', 'in:OP,IP'],
            'patient_from' => ['nullable', 'string', 'max:255'],
            'specimen_types' => ['nullable', 'array'],
            'specimen_types.*' => ['nullable', 'string', 'max:255'],
            'is_stat' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'uhid.exists' => 'No patient found with the given UHID.',
            'test_ids.*.exists' => 'One or more test IDs are invalid.',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'uhid' => [
                'description' => 'Patient UHID',
                'required' => true,
                'example' => 'UHID000001',
            ],
            'test_ids' => [
                'description' => 'Array of test IDs',
                'required' => true,
                'example' => [1, 2, 3],
            ],
            'referred_by' => [
                'description' => 'Referring doctor name',
                'required' => false,
            ],
            'patient_type' => [
                'description' => 'OP or IP',
                'required' => false,
                'example' => 'OP',
            ],
            'patient_from' => [
                'description' => 'Department / ward',
                'required' => false,
            ],
            'specimen_types' => [
                'description' => 'Array of specimen types per test',
                'required' => false,
                'example' => ['Blood', 'Serum'],
            ],
            'is_stat' => [
                'description' => 'Mark as STAT (urgent)',
                'required' => false,
                'example' => false,
            ],
        ];
    }
}
