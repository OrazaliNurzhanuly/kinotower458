<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserRatingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

/** Оценки пользователя: список, добавление, удаление */
class UserRatingController extends Controller
{
    use ResolvesOwnUser;

    /** GET /users/{user-id}/ratings */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $ratings = $user->ratings()->whereHas('film')->with('film')->latest()->orderByDesc('id')->get();

        return response()->json(['ratings' => UserRatingResource::collection($ratings)->resolve()]);
    }

    /** POST /users/{user-id}/ratings — одна оценка на фильм */
    public function store(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        // Код 401 и текст ответа заданы спецификацией
        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            return response()->json(['status' => 'invalid', 'message' => 'Score exist'], 401);
        }

        $rating = $user->ratings()->create(['film_id' => $data['film_id'], 'grade' => $data['ball']]);

        return response()->json((new UserRatingResource($rating->load('film')))->resolve(), 201);
    }

    /** DELETE /users/{user-id}/ratings/{id} */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $rating = $user->ratings()->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }
}
