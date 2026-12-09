<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Форма входа в админку */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // форма входа доступна гостям
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите email',
            'email.email' => 'Некорректный email',
            'password.required' => 'Введите пароль',
        ];
    }
}
