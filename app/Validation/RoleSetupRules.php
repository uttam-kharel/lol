<?php

namespace App\Validation;

use Illuminate\Validation\Rule;

class RoleSetupRules
{
    public static function save(): array
    {
        return [
            'activeRoleId' => [
                'required',
                'integer',
                Rule::exists('roles', 'id'),
            ],
        ];
    }
}
