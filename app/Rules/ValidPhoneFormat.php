<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates phone number format for patient and contact registration.
 *
 * Accepts international formats: +977-9812345678, 9812345678, (123) 456-7890, etc.
 */
class ValidPhoneFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $pattern = '/^[0-9\-\+\s\(\)]{7,20}$/';

        if (!preg_match($pattern, $value)) {
            $fail('The :attribute must be a valid phone number (7-20 digits, may include +, -, spaces, and parentheses).');
        }
    }
}
