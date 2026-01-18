<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChildSpouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'child_id' => 'required|exists:childrens,id',
            'spouse_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'qualification' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'child_id.required' => 'Child ID is required.',
            'child_id.exists' => 'The specified child does not exist.',
        ];
    }
}
