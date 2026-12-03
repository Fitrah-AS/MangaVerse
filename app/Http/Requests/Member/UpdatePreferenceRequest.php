<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'reading_mode' => ['required', 'in:vertical,paged'],
            'image_quality' => ['required', 'in:data,data-saver'],
            'preferred_language' => ['required', 'in:en,id,all'],
            'default_comic_type' => ['required', 'in:all,manga,manhwa,manhua'],
            'content_filter' => ['required', 'in:safe,all'],
        ];
    }
}
