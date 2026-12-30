<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The public examinee number lookup: who, and for which examination.
 */
class LookupRequest extends FormRequest
{
    /**
     * Trims names and strips markup before validating, as the legacy page did.
     */
    protected function prepareForValidation(): void
    {
        foreach (['last_name', 'first_name', 'middle_name'] as $field) {
            $this->merge([$field => mb_substr(trim(strip_tags((string) $this->input($field))), 0, 100)]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'min:1'],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'schedule_id.required' => 'A valid examination schedule must be selected.',
            'schedule_id.integer' => 'A valid examination schedule must be selected.',
            'last_name.required' => 'Last name is required.',
            'first_name.required' => 'First name is required.',
            'date_of_birth.required' => 'A valid date of birth is required.',
            'date_of_birth.date_format' => 'A valid date of birth is required.',
            'date_of_birth.before_or_equal' => 'Date of birth is not a valid calendar date.',
        ];
    }
}
