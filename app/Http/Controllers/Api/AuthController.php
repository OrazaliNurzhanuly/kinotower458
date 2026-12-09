<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SigninRequest;
use App\Http\Requests\Api\SignupRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Регистрация, вход и выход через токены Laravel Sanctum.
 * Токен передаётся в заголовке Authorization: Bearer <token>.
 */
class AuthController extends Controller
{
    /** POST /auth/signup — создаёт пользователя и сразу выдаёт токен */
    public function signup(SignupRequest $request): JsonResponse
    {
        $user = User::create($request->validated());   // пароль хешируется кастом 'hashed' в модели

        return $this->tokenResponse($user, 201);
    }

    /** POST /auth/signin */
    public function signin(SigninRequest $request): JsonResponse
    {
        $data = $request->validated();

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
