<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'min:4',
                'max:20',
                'regex:/^[a-zA-Z0-9_]+$/', // only letters, numbers, underscores
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',    // at least 1 uppercase
                'regex:/[a-z]/',    // at least 1 lowercase
                'regex:/[0-9]/',    // at least 1 digit
                'regex:/[@$!%*?&]/' // at least 1 special character
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'username.regex' => 'Username may only contain letters, numbers, and underscores.',
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
        ];
    }
}
