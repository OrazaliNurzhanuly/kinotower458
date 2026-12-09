<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** POST /auth/signup */
class SignupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            // unique проверяет и мягко удалённых: email в таблице уникален на уровне БД
            'email' => ['required', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ];
    }
}
