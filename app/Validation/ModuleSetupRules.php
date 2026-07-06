<?php

namespace App\Validation;

use Illuminate\Validation\Rule;

/**
 * Reusable validation rules for module setup/configuration.
 */
class ModuleSetupRules
{
    /**
     * Rules for creating/updating a module.
     *
     * @param  string|null  $ignoreId  Module ID to ignore during unique checks
     * @return array<string, mixed>
     */
    public static function create(?string $ignoreId = null): array
    {
        return [
            'moduleId' => [
                'required',
                'string',
                Rule::unique('modules', 'id')->ignore($ignoreId),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('modules', 'name')->ignore($ignoreId),
            ],
            'icon' => 'required|string',
            'color' => 'required|string|max:50',
            'order_index' => 'integer|min:0',
        ];
    }
}
