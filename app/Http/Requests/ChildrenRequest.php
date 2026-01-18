<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChildrenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_id' => 'required|exists:leads,id',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'age' => 'nullable|integer|min:0|max:150',
            'qualification' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'married' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required' => 'Lead ID is required.',
            'lead_id.exists' => 'The specified lead does not exist.',
            'married.boolean' => 'Married must be true or false.',
        ];
    }
}
