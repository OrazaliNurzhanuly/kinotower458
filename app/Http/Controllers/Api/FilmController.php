<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FilmResource;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    /** Поля сортировки из спецификации → столбцы в запросе */
    private const SORT_COLUMNS = [
        'name' => 'name',
        'year' => 'year_of_issue',
        'rating' => 'ratings_avg_grade',
    ];

    /** GET /films — список с поиском, фильтрами, сортировкой и пагинацией */
    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['integer', 'min:1'],
            'size' => ['integer', 'min:1'],
            'sortBy' => [Rule::in(array_keys(self::SORT_COLUMNS))],
            'sortDir' => [Rule::in(['asc', 'desc'])],
            'category' => ['integer', 'min:0'],
            'country' => ['integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $size = (int) ($params['size'] ?? 10);
        $sortBy = $params['sortBy'] ?? 'name';
        $sortDir = $params['sortDir'] ?? 'asc';
        $category = (int) ($params['category'] ?? 0);   // 0 — без фильтра
        $country = (int) ($params['country'] ?? 0);
        $search = $params['search'] ?? null;

        $query = Film::query()
            ->when($category, fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category)))
            ->when($country, fn ($q) => $q->where('country_id', $country))
            ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'));

        $total = (clone $query)->count();

        $films = $this->withDetails($query)
            ->orderBy(self::SORT_COLUMNS[$sortBy], $sortDir)
            ->orderBy('id')                         // стабильный порядок при равных значениях
            ->forPage($page, $size)
            ->get();

        return response()->json([
            'page' => $page,
            'size' => $films->count(),              // фактический размер страницы
            'total' => $total,
            'films' => FilmResource::collection($films)->resolve(),
        ]);
    }

    /** GET /films/{id} */
    public function show(string $id): JsonResponse
    {
        $film = $this->withDetails(Film::query())->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json((new FilmResource($film))->resolve());
    }

    /** GET /films/{id}/reviews — только одобренные отзывы */
    public function reviews(string $id): JsonResponse
    {
        $film = Film::find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', true)
            ->whereHas('user')                      // отзывы удалённых пользователей не показываем
            ->with('user')
            ->latest()
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'reviews' => $reviews->map(fn ($review) => [
                'id' => $review->id,
                'user' => ['id' => $review->user->id, 'fio' => $review->user->fio],
                'message' => $review->message,
                'created_at' => $review->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
            ]),
        ]);
    }

    /** Подгружает всё, что нужно FilmResource: страну, жанры, средний балл и число отзывов */
    private function withDetails($query)
    {
        return $query->with(['country', 'categories'])
            ->withAvg('ratings', 'grade')
            // считаем только одобренные — те же, что отдаёт GET /films/{id}/reviews
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)]);
    }
}
