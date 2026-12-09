<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Добавление жанра к фильму (/admin/films/{film}/categories) */
class AttachCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                // жанр ещё не привязан к этому фильму
                Rule::unique('categories_films')->where('film_id', $this->route('film')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Выберите жанр',
            'category_id.exists' => 'Жанр не найден',
            'category_id.unique' => 'Этот жанр уже есть у фильма',
        ];
    }
}
