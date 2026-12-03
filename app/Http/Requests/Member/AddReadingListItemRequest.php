<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class AddReadingListItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'reading_list_id' => ['required', 'integer', 'exists:reading_lists,id'],
            'provider' => ['required', 'string', 'in:mangadex,anilist,local'],
            'external_id' => ['required', 'string', 'max:128', 'regex:/^[A-Za-z0-9_-]+$/'],
            'comic_title' => ['required', 'string', 'max:255'],
            'cover_url' => ['nullable', 'url', 'max:500'],
            'comic_type' => ['nullable', 'string', 'in:manga,manhwa,manhua,other'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
