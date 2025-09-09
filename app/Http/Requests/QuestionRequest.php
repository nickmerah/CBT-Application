<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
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
            'qtype'       => 'required|in:mcsa,mcma,mc,sa,la',
            'cid'         => 'required|integer',
            'question'    => 'required|string',
            'description' => 'nullable|string',
            'option'      => 'array',
            'option.*'    => 'nullable|string',
            'score'       => 'nullable',
            'colA'        => 'array',
            'colA.*'      => 'nullable|string',
            'colB'        => 'array',
            'colB.*'      => 'nullable|string',
            'answer'      => 'nullable|string',
        ];
    }
}
