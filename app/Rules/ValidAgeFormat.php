<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates age format for patient registration.
 *
 * Accepts: 25, 6.5, 2Y, 6M, 12YRS, 3MTH, 10DAY, 18y, 5m, 300d, etc.
 */
class ValidAgeFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $pattern = '/^[0-9]+(\.[0-9]+)?(\s*(Y|M|D|y|m|d|YRS|MTH|DAY|yrs|mth|day)s?)?$/';

        if (!preg_match($pattern, $value)) {
            $fail('The :attribute must be a valid age (e.g., 25, 6.5, 2Y, 6M, 12YRS, 10DAY).');
        }
    }
}
