<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'pipeline_stage_id' => ['required', 'integer', 'exists:pipeline_stages,id'],
            'contact_type' => ['required', 'string', Rule::in(['donor_family', 'volunteer', 'school_partner'])],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'email.email' => 'Please enter a valid email address.',
            'pipeline_stage_id.required' => 'Please select a pipeline stage.',
            'pipeline_stage_id.exists' => 'Selected pipeline stage is invalid.',
            'contact_type.required' => 'Please select a contact type.',
            'contact_type.in' => 'Selected contact type is invalid.',
        ];
    }
}