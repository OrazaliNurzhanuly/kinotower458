<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/** Отзыв пользователя: к какому фильму, текст, статус модерации. */
class UserReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => ['id' => $this->film->id, 'name' => $this->film->name],
            'message' => $this->message,
            'is_approved' => (int) $this->is_approved,
            'created_at' => $this->iso($this->created_at),
        ];
    }
}
