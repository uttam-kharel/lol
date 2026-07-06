<?php

namespace App\Validation;

use Illuminate\Validation\Rule;

/**
 * Reusable validation rules for test/department/group/parameter setup.
 *
 * Used by both Setup\TestSetup and PatientAdmin\Setup\TestSetup / DepartmentSetup.
 */
class TestSetupRules
{
    /**
     * Rules for creating/updating a test department.
     */
    public static function department(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('test_departments', 'name')->ignore($ignoreId),
            ],
        ];
    }

    /**
     * Rules for creating/updating a test group.
     */
    public static function group(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('test_groups', 'name')->ignore($ignoreId),
            ],
        ];
    }

    /**
     * Rules for creating/updating a test (Setup area).
     *
     * @param  int|string|null  $ignoreId  Test ID to ignore during unique name check
     */
    public static function test(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tests', 'name')->ignore($ignoreId),
            ],
            'selectedDepartmentId' => 'required|exists:test_departments,id',
            'selectedGroupId' => 'required|exists:test_groups,id',
            'unit' => 'nullable|string|max:50',
            'method' => 'nullable|string|max:100',
            'default_price' => 'nullable|numeric|min:0|max:999999.99',
        ];
    }

    /**
     * Rules for creating/updating a test in PatientAdmin setup.
     */
    public static function patientAdminTest(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tests', 'name')->ignore($ignoreId),
            ],
            'price' => 'required|numeric|min:0',
            'department_id' => 'required|exists:test_departments,id',
            'group_id' => 'nullable|exists:test_groups,id',
            'unit' => 'nullable|string|max:50',
            'method' => 'nullable|string|max:50',
        ];
    }

    /**
     * Rules for creating/updating a test parameter.
     *
     * @param  int|string|null  $ignoreId    Parameter ID to ignore during unique name check
     * @param  int|string|null  $testId      The test the parameter belongs to (scoped uniqueness)
     */
    public static function parameter(?int $ignoreId = null, ?int $testId = null): array
    {
        $nameRule = ['required', 'string', 'max:255'];

        if ($testId) {
            // Scoped uniqueness: parameter name must be unique within a specific test
            $nameRule[] = Rule::unique('test_parameters', 'name')
                ->ignore($ignoreId)
                ->where('test_id', $testId);
        }

        return [
            'name' => $nameRule,
            'selectedTestId' => 'required|exists:tests,id',
            'unit' => 'nullable|string|max:50',
            'reference_range' => 'nullable|string|max:500',
            'is_header' => 'boolean',
        ];
    }
}
