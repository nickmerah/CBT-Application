<?php

namespace App\Http\Requests;

use App\Models\Support\Classes;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $schoolId = auth('admin')->user()->school_id;

        return [
            'deptName' => [
                'required',
                'string',
                'max:150',
                Rule::unique((new Classes())->getTable(), 'deptName')
                    ->where('school_id', $schoolId)
                    ->ignore($this->route('classes'), 'deptID'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'deptName.required' => 'Class name is required.',
            'deptName.unique'   => 'This class name already exists.',
        ];
    }
}
