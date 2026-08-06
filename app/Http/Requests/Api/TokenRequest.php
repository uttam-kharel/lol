<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class TokenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'username' => [
                'description' => 'User username',
                'required' => true,
            ],
            'password' => [
                'description' => 'User password',
                'required' => true,
            ],
            'device_name' => [
                'description' => 'A name for the device/token (e.g. "HIS-Integration")',
                'required' => true,
            ],
        ];
    }
}
