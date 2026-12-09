<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Добавление и изменение страны */
class CountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // доступ проверяет middleware auth:admin
    }

    public function rules(): array
    {
        return [
            // при изменении в маршруте есть {country}: ignore — чтобы страна не конфликтовала сама с собой
            'name' => ['required', 'string', 'max:100', Rule::unique('countries', 'name')->ignore($this->route('country'))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите название страны',
            'name.max' => 'Не длиннее :max символов',
            'name.unique' => 'Такая страна уже есть',
        ];
    }
}
