<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Регистрация, вход и выход через токены Laravel Sanctum.
 * Токен передаётся в заголовке Authorization: Bearer <token>.
 */
class AuthController extends Controller
{
    /** POST /auth/signup — создаёт пользователя и сразу выдаёт токен */
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            // unique проверяет и мягко удалённых: email в таблице уникален на уровне БД
            'email' => ['required', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ]);

        $user = User::create($data);   // пароль хешируется кастом 'hashed' в модели

        return $this->tokenResponse($user, 201);
    }

    /** POST /auth/signin */
    public function signin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'min:4', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
        ]);

        // Мягко удалённые пользователи не находятся — войти в удалённый аккаунт нельзя
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['status' => 'invalid', 'message' => 'Wrong email or password'], 401);
        }

        return $this->tokenResponse($user, 200);
    }

    /** POST /auth/signout — удаляет только токен текущего сеанса */
    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }

    private function tokenResponse(User $user, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ], $status);
    }
}
