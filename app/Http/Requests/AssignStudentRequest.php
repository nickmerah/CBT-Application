<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignStudentRequest extends FormRequest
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

        return [
            'classes' => [
                'required',
                'integer',
            ],
            'studentlist' => [
                'required',
                'array',
                'exists:users,uid',
            ],
            'examId' => [
                'required'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'classes.required' => 'Student Class is required.',
            'classes.integer'  => 'Invalid Class selected.',

            'studentlist.required' => 'You must select a student.',
        ];
    }
}
