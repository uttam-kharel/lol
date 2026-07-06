<?php

namespace App\Validation;

class VerificationRules
{
    public static function verify(): array
    {
        return [
            'labNo' => 'required|string|exists:lab_orders,lab_no',
            'sampleIds' => 'nullable|array',
            'sampleIds.*' => 'integer|exists:samples,id',
        ];
    }
}
