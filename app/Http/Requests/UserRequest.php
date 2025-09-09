<?php

namespace App\Http\Requests;

use App\Models\Support\AdminUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $schoolId = auth('admin')->user()->school_id;

        return [
            'passwordCheck' => ['required', 'in:0,1'],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:20',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique((new AdminUser())->getTable(), 'username')
                    ->where('school_id', $schoolId)
                    ->ignore($this->route('user'), 'uid'),
            ],
            'password' => [
                'nullable', // make optional by default
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
                'required_if:passwordCheck,1', // required if passwordCheck is 1 ("Yes")
            ],
            'user_status' => [
                'required',
                'string',
                'max:8',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username is required.',
            'username.unique'   => 'This Username already exists.',
            'username.regex' => 'Username may only contain letters, numbers, and underscores.',
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'user_status.required' => 'User Status is required.',
        ];
    }
}
