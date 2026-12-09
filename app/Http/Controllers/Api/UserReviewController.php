<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserReviewResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

/** Отзывы пользователя: список, добавление, удаление */
class UserReviewController extends Controller
{
    use ResolvesOwnUser;

    /** GET /users/{user-id}/reviews */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $reviews = $user->reviews()->whereHas('film')->with('film')->latest()->orderByDesc('id')->get();

        return response()->json(['reviews' => UserReviewResource::collection($reviews)->resolve()]);
    }

    /** POST /users/{user-id}/reviews — новый отзыв уходит на модерацию (is_approved = 0) */
    public function store(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $review = $user->reviews()->create([...$data, 'is_approved' => false]);

        return response()->json((new UserReviewResource($review->load('film')))->resolve(), 201);
    }

    /** DELETE /users/{user-id}/reviews/{id} */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        // Ищем только среди отзывов этого пользователя — чужой отзыв для него «не найден»
        $review = $user->reviews()->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }
}
