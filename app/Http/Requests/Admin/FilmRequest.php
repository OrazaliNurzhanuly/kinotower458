<?php

namespace App\Http\Requests\Admin;

use App\Models\Film;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Добавление и изменение фильма */
class FilmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:1000'],
            // тип YEAR в MySQL хранит 1901–2155
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:'.(now()->year + 5)],
            'age' => ['required', 'integer', Rule::in(Film::AGES)],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['required', 'url:http,https', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле обязательно',
            'integer' => 'Нужно целое число',
            'url' => 'Нужна ссылка вида https://...',
            'duration.min' => 'Длительность — от :min минуты',
            'duration.max' => 'Длительность — не больше :max минут',
            'year_of_issue.min' => 'Год — не раньше :min',
            'year_of_issue.max' => 'Год — не позже :max',
            'age.in' => 'Выберите ограничение из списка',
            'country_id.exists' => 'Страна не найдена',
            'max' => 'Не длиннее :max символов',
        ];
    }
}
