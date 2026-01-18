<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // dd('test1');
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:20',
            'qualification' => 'required|string|max:20',

            'occupation_type' => 'nullable|in:job,business',
            'occupation_name' => 'required_with:occupation_type|string|max:255',

            'father_name' => 'nullable|string|max:255',
            'father_age' => 'nullable|integer|between:18,150',

            'mother_name' => 'nullable|string|max:255',
            'mother_age' => 'nullable|integer|between:18,150',

            'married_status' => 'nullable|boolean',
            'wife_name' => 'required_if:married_status,1|string|max:255',
            'wife_age' => 'nullable|integer|between:18,130',
            'wife_qualification' => 'nullable|string|max:255',

            'children' => 'nullable|array',
            'children.*.name' => 'required|string|max:255',
            'children.*.gender' => 'nullable|in:male,female,other',
            'children.*.age' => 'nullable|integer|between:0,130',
            'children.*.qualification' => 'nullable|string|max:255',
            'children.*.location' => 'nullable|string|max:255',
            'children.*.married' => 'nullable|boolean',
            'children.*.spouse_name' => 'required_if:children.*.married,true|string|max:255',
            'children.*.spouse_age' => 'nullable|integer|between:18,130',
            'children.*.spouse_qualification' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'children.*.name.required' => 'Child name is required.',
            'children.*.spouse_name.required_if' => 'Spouse name is required if child is married.',
            'wife_name.required_if' => 'Wife name is required if the lead is married.',
        ];
    }
}
