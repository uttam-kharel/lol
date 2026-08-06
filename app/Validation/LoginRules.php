<?php

namespace App\Validation;

/**
 * Reusable validation rules for authentication.
 */
class LoginRules
{
    /**
     * Rules for the login form.
     *
     * @return array<string, mixed>
     */
    public static function login(): array
    {
        return [
            'username' => 'required|string',
            'password' => 'required|string',

        ];
    }
}
