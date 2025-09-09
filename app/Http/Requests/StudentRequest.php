<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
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
        $studentId = $this->route('student');

        return [
            'registration_no' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'registration_no')
                    ->ignore($studentId, 'uid')
                    ->where('school_id', $schoolId),
            ],
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],
            'last_name' => [
                'required',
                'string',
                'max:100',
            ],
            'other_name' => [
                'nullable',
                'string',
                'max:100',
            ],
            'dept' => [
                'required',
                'integer',
            ],
            'user_status' => [
                'required',
                'string',
                'max:8',
                'in:Active,Inactive',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'registration_no.required' => 'Registration number is required.',
            'registration_no.unique'   => 'This registration number already exists for your school.',
            'registration_no.max'      => 'Registration number cannot exceed 100 characters.',

            'first_name.required' => 'First name is required.',
            'first_name.max'      => 'First name cannot exceed 100 characters.',

            'last_name.required' => 'Last name is required.',
            'last_name.max'      => 'Last name cannot exceed 100 characters.',

            'other_name.max' => 'Other name cannot exceed 100 characters.',

            'dept.required' => 'Class is required.',
            'dept.integer'      => 'Class cannot  must be a number.',

            'user_status.required' => 'User status is required.',
            'user_status.in'       => 'User status must be one of: active, inactive',
            'user_status.max'      => 'User status cannot exceed 8 characters.',
        ];
    }
}
