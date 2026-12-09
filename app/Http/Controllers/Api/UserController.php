<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Личный кабинет: просмотр, изменение и удаление своего аккаунта */
class UserController extends Controller
{
    use ResolvesOwnUser;

    /** GET /users/{id} */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $this->ownUser($request, $id)->load('gender')->loadCount(['reviews', 'ratings']);

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => $user->gender ? ['id' => $user->gender->id, 'name' => $user->gender->name] : null,
            'reviewCount' => $user->reviews_count,
            'ratingCount' => $user->ratings_count,
        ]);
    }

    /** PUT /users — меняет данные текущего пользователя */
    public function update(UpdateUserRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    /** DELETE /users — мягко удаляет аккаунт и отзывает все его токены */
    public function destroy(Request $request): Response
    {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();   // 204, пустое тело
    }
}
