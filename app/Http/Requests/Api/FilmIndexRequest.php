<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** GET /films — параметры поиска, фильтров, сортировки и пагинации */
class FilmIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // открытый эндпоинт
    }

    public function rules(): array
    {
        return [
            'page' => ['integer', 'min:1'],
            'size' => ['integer', 'min:1'],
            'sortBy' => [Rule::in(['name', 'year', 'rating'])],
            'sortDir' => [Rule::in(['asc', 'desc'])],
            'category' => ['integer', 'min:0'],   // 0 — без фильтра
            'country' => ['integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ];
    }
}
