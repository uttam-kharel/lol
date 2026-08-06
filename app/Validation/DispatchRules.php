<?php

namespace App\Validation;

class DispatchRules
{
    public static function dispatchTest(): array
    {
        return [
            'testId' => 'required|integer|min:1|exists:samples,id',
        ];
    }

    public static function dispatchSelected(): array
    {
        return [
            'selectedIds' => 'required|array|min:1',
            'selectedIds.*' => 'integer|min:1|exists:samples,id',
        ];
    }

    public static function dispatchReport(): array
    {
        return [
            'labNo' => 'required|string|exists:lab_orders,lab_no',
        ];
    }
}
