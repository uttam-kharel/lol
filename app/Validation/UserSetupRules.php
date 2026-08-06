<?php

namespace App\Validation;

use Illuminate\Validation\Rule;

/**
 * Reusable validation rules for user setup/management.
 *
 * Provides static methods returning rule arrays for both
 * the Setup and UserManagement Livewire components.
 */
class UserSetupRules
{
    /**
     * Base rules shared between both UserSetup components.
     *
     * @param  int|string|null  $ignoreId  User ID to ignore during unique checks
     * @return array<string, mixed>
     */
    public static function base(?int $ignoreId = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($ignoreId),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($ignoreId),
            ],
            'subOrg' => 'required|string|max:100',
            'branch' => 'nullable|string|max:100',
            'selectedRole' => [
                'required',
                'string',
                Rule::exists('roles', 'name'),
            ],
        ];
    }

    /**
     * Password rules for new user creation.
     *
     * @return array<string, mixed>
     */
    public static function passwordCreate(): array
    {
        return [
            'password' => 'required|string|min:4',
            'confirmPassword' => 'required|same:password',
        ];
    }

    /**
     * Password rules for user update (optional).
     *
     * @return array<string, mixed>
     */
    public static function passwordUpdate(): array
    {
        return [
            'password' => 'nullable|string|min:4',
            'confirmPassword' => 'nullable|same:password',
        ];
    }

    /**
     * Rules for the Setup\UserSetup component (Settings area).
     *
     * @param  int|string|null  $ignoreId
     * @param  bool  $isCreate
     * @return array<string, mixed>
     */
    public static function setup(?int $ignoreId = null, bool $isCreate = true): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($ignoreId),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($ignoreId),
            ],
            'role' => [
                'required',
                'string',
                'max:50',
                Rule::exists('roles', 'name'),
            ],
            'subOrg' => 'nullable|string',
            'branch' => 'nullable|string',
            'password' => $isCreate ? 'required|string|min:8' : 'nullable|string|min:8',
        ];
    }
}
