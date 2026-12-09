<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Фильтры списка отзывов: фильм и статус модерации */
class ReviewFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'film_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:pending,approved'],   // pending — на модерации, approved — одобренные
        ];
    }
}
