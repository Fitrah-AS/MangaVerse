<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'min:2', 'max:60'],
            'site_tagline' => ['required', 'string', 'max:180'],
            'catalog_per_page' => ['required', 'integer', 'min:6', 'max:40'],
            'allow_guest_reading' => ['nullable', 'boolean'],
            'maintenance_banner' => ['nullable', 'string', 'max:255'],
        ];
    }
}
