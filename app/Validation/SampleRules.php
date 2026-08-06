<?php

namespace App\Validation;

class SampleRules
{
    public static function collection(): array
    {
        return [
            'sampleIds' => 'required|array|min:1',
            'sampleIds.*' => 'integer|min:1|exists:samples,id',
        ];
    }

    public static function remarks(): array
    {
        return [
            'remarks' => 'nullable|string|max:500',
        ];
    }

    public static function status(): array
    {
        return [
            'status' => 'required|string|in:Pending,Collected,Finding Entered,Verified,Dispatched,Hold,Rejected',
        ];
    }

    public static function printAndCollect(): array
    {
        return [
            'labNo' => 'required|string|exists:lab_orders,lab_no',
        ];
    }
}
