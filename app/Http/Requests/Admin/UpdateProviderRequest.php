<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'is_enabled' => ['nullable', 'boolean'],
            'compliance_approved' => ['nullable', 'boolean'],
            'priority' => ['required', 'integer', 'min:1', 'max:100'],
            'rate_limit_per_minute' => ['required', 'integer', 'min:10', 'max:600'],
            'cache_ttl_seconds' => ['required', 'integer', 'min:60', 'max:86400'],
            'timeout_seconds' => ['required', 'integer', 'min:3', 'max:30'],
            'compliance_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
