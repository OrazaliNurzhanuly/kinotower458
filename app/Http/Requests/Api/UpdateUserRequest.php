<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** PUT /users — изменение данных текущего пользователя */
class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // доступ уже проверил middleware auth:sanctum
    }

    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            // свой текущий email не считается занятым
            'email' => ['required', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ];
    }
}
