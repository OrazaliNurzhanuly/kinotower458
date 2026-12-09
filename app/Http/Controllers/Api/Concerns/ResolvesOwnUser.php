<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

/**
 * Эндпоинты /users/{user-id}/... работают только со своим аккаунтом.
 * Нет такого пользователя → 404 «User not found»; чужой аккаунт → 403.
 */
trait ResolvesOwnUser
{
    protected function ownUser(Request $request, string $userId): User
    {
        $user = User::find($userId);

        if (! $user) {
            throw new HttpResponseException(response()->json(['message' => 'User not found'], 404));
        }

        if ($user->id !== $request->user()->id) {
            throw new HttpResponseException(response()->json(['message' => 'Forbidden'], 403));
        }

        return $user;
    }
}
