<?php

namespace App\Validation;

class FindingRules
{
    public static function create(): array
    {
        return [
            'finding' => 'nullable|string|max:500',
            'sampleId' => 'required|integer|exists:samples,id',
            'paramId' => 'required|integer|exists:test_parameters,id',
            'flag' => 'nullable|string|in:Normal,High,Low,Panic',
        ];
    }

    public static function saveEntry(): array
    {
        return [
            'data.testGroups.*.tests.*.finding' => 'nullable|string|max:500',
            'data.testGroups.*.tests.*.sampleId' => 'required|integer|exists:samples,id',
            'data.testGroups.*.tests.*.paramId' => 'required|integer|exists:test_parameters,id',
        ];
    }
}
