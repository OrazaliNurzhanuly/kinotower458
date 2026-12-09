<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Добавление и изменение жанра */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $parentRules = ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')];

        // При изменении нельзя выбрать родителем сам жанр и его подкатегории — иначе цикл
        if ($category = $this->route('category')) {
            $parentRules[] = Rule::notIn($category->forbiddenParentIds());
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => $parentRules,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите название жанра',
            'name.max' => 'Не длиннее :max символов',
            'parent_id.exists' => 'Родительский жанр не найден',
            'parent_id.not_in' => 'Нельзя выбрать этот жанр родителем',
        ];
    }
}
