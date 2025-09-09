<?php

namespace App\Http\Requests;

use App\Models\Support\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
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
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique((new Subject())->getTable(), 'category_name')
                    ->where('school_id', $schoolId)
                    ->ignore($this->route('subject'), 'cid'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_name.required' => 'Subject area name is required.',
            'category_name.unique'   => 'This subject area name already exists.',
        ];
    }
}
