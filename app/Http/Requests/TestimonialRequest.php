<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Status;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'message' => 'required|string',
            'status' => ['required', new Enum(Status::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the name.',
            'message.required' => 'Please enter a message.',
            'status.required' => 'Please select the status.',
            'status.enum' => 'Status must be either Active or Inactive.',
        ];
    }
}
