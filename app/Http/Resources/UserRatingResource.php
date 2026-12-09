<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Оценка пользователя. В нашей базе поле называется grade (так сделано на первом этапе),
 * в API оно принимается как ball и отдаётся как score — по спецификации.
 */
class UserRatingResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => ['id' => $this->film->id, 'name' => $this->film->name],
            'score' => $this->grade,
            'created_at' => $this->iso($this->created_at),
        ];
    }
}
