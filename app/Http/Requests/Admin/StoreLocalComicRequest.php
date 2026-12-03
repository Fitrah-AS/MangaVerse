<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocalComicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxYear = (int) date('Y') + 1;

        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'alt_titles' => ['nullable', 'string', 'max:500'],
            'synopsis' => ['nullable', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'comic_type' => ['required', 'in:manga,manhwa,manhua'],
            'status' => ['required', 'in:ongoing,completed,hiatus,cancelled'],
            'release_year' => ['nullable', 'integer', 'min:1950', "max:{$maxYear}"],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'genres' => ['nullable', 'string', 'max:500'],
            'authors' => ['nullable', 'string', 'max:255'],
            'artists' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
