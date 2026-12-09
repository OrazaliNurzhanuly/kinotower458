<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Фильм в списке и в карточке. Ожидает, что в запросе подгружены
 * country, categories, ratings_avg_grade (withAvg) и reviews_count (withCount).
 */
class FilmResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => $this->age,
            'link_img' => $this->link_img ?: null,
            'link_kinopoisk' => $this->link_kinopoisk ?: null,
            'link_video' => $this->link_video,
            'created_at' => $this->iso($this->created_at),
            'country' => $this->country ? ['id' => $this->country->id, 'name' => $this->country->name] : null,
            'categories' => $this->categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values(),
            'ratingAvg' => round((float) $this->ratings_avg_grade, 1),
            'reviewCount' => (int) $this->reviews_count,
        ];
    }
}
