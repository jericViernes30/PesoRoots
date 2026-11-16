<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFamilyMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birthdate' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['male', 'female', 'prefer_not_to_say'])],
            'relationship' => ['required', Rule::in([
                'father',
                'mother',
                'child',
                'spouse',
                'sibling',
                'grandparent',
                'guardian',
                'other',
            ])],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:150'],
            'employment_status' => ['required', Rule::in([
                'employed',
                'self_employed',
                'unemployed',
                'student',
            ])],
            'monthly_income' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ];
    }
}
