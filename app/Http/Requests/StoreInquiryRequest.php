<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'service_id' => [
                'nullable',
                'integer',
                Rule::exists('services', 'id')->where('is_active', true),
            ],
            'project_brief' => ['required', 'string', 'min:15', 'max:3000'],
            'budget_range' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter a valid email address.',
            'email.email' => 'The email format is not valid.',
            'service_id.exists' => 'Selected service is not available.',
            'project_brief.required' => 'Please describe your project scope or goals.',
            'project_brief.min' => 'Project brief should be at least 15 characters.',
        ];
    }
}
