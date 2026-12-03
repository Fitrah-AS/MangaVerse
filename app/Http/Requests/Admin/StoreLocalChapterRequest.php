<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocalChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'chapter_number' => ['required', 'string', 'max:32'],
            'volume' => ['nullable', 'string', 'max:32'],
            'title' => ['nullable', 'string', 'max:255'],
            'language' => ['required', 'in:id,en'],
            'scanlation_group' => ['nullable', 'string', 'max:150'],
            'is_published' => ['nullable', 'boolean'],
            'pages' => ['required', 'array', 'min:1', 'max:100'],
            'pages.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
