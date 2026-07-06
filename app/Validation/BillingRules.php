<?php

namespace App\Validation;

/**
 * Reusable validation rules for billing operations.
 */
class BillingRules
{
    /**
     * Rules for lab order / billing creation.
     *
     * @return array<string, mixed>
     */
    public static function create(): array
    {
        return [
            'referredBy' => 'nullable|string|max:255',
            'patientFromType' => 'required|string|in:OP,IP,ER',
            'specimenType' => 'nullable|string|max:100',
            'selectedTests' => 'required|array|min:1',
            'selectedTests.*' => 'integer|min:1|exists:tests,id',
        ];
    }
}
