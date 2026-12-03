<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxYear = (int) date('Y') + 1;

        return [
            'q' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'in:manga,manhwa,manhua'],
            'genre' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', 'in:ongoing,completed,hiatus,cancelled'],
            'year' => ['nullable', 'integer', 'min:1950', "max:{$maxYear}"],
            'sort' => ['nullable', 'in:popular,latest,rating'],
            'page' => ['nullable', 'integer', 'min:1', 'max:500'],
            'skeleton' => ['nullable', 'boolean'],
        ];
    }
}
