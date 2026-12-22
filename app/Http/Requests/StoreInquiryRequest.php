<?php

namespace App\Http\Requests;

use App\Domain\Contracts\TurnstileGateway;
use App\Rules\Turnstile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $sanitized = [];

        foreach (['name', 'email', 'contact_info', 'project_brief', 'budget_range'] as $field) {
            $value = $this->input($field);

            if (! is_string($value)) {
                continue;
            }

            $value = strip_tags($value);
            $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? $value;

            $sanitized[$field] = $field === 'project_brief'
                ? trim($value)
                : trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
        }

        $this->merge($sanitized);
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
            'turnstile_token' => [
                Rule::requiredIf(fn (): bool => app(TurnstileGateway::class)->enabled()),
                'nullable',
                'string',
                'max:2048',
                new Turnstile,
            ],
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
            'turnstile_token.required' => 'Please complete the security check before submitting.',
        ];
    }
}
