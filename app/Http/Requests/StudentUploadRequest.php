<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentUploadRequest extends FormRequest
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
            'dept' => [
                'required',
                'integer',
            ],
            'file' => [
                'required',
                'file',
                'mimes:csv',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'dept.required' => 'Student Class is required.',
            'dept.integer'  => 'Invalid Class selected.',

            'file.required' => 'You must select a file to upload.',
            'file.file'     => 'The uploaded item must be a valid file.',
            'file.mimes'    => 'The file must be in CSV format.',
            'file.max'      => 'The file size must not exceed 2MB.',
        ];
    }
}
