<?php

namespace App\Validation;

use App\Rules\ValidAgeFormat;
use App\Rules\ValidPhoneFormat;

/**
 * Reusable validation rules for patient registration.
 *
 * Provides static methods returning rule arrays for various
 * patient registration scenarios, ensuring consistency
 * across Livewire components and any future controller endpoints.
 */
class PatientRegistrationRules
{
    /**
     * Rules for the patient registration / update form.
     *
     * @return array<string, mixed>
     */
    public static function create(): array
    {
        return [
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'age' => ['required', 'string', 'max:10', new ValidAgeFormat],
            'gender' => 'required|in:M,F,O',
            'phone' => ['nullable', 'string', 'max:20', new ValidPhoneFormat],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'municipality' => 'nullable|string|max:100',
            'wardNo' => 'nullable|string|max:20',
            'relativeName' => 'nullable|string|max:255',
            'relativeRelation' => 'nullable|string|max:100',
            'relativeContact' => ['nullable', 'string', 'max:20', new ValidPhoneFormat],
            'opdCharge' => 'nullable|numeric|min:0|max:999999.99',
            'scheme' => 'nullable|string|max:50',
            'title' => 'nullable|string|max:20',
            'dobBS' => 'nullable|string|max:20',
            'isTG' => 'boolean',
            'isMLC' => 'boolean',
            'mlcType' => 'nullable|string|max:50',
        ];
    }
}
