<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    /** Все оценки или оценки выбранного фильма (?film_id=…) */
    public function index(Request $request): View
    {
        $filters = $request->validate(['film_id' => ['nullable', 'integer']]);

        $film = isset($filters['film_id']) ? Film::withTrashed()->find($filters['film_id']) : null;

        $query = Rating::query()->when($film, fn ($q) => $q->where('film_id', $film->id));

        // Средний балл и количество считаем по тем же условиям, что и список
        $stats = (clone $query)->selectRaw('COUNT(*) as total, AVG(grade) as avg_grade')->first();

        $ratings = $query
            ->with([
                'film' => fn ($q) => $q->withTrashed(),
                'user' => fn ($q) => $q->withTrashed(),
            ])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.ratings.index', [
            'ratings' => $ratings,
            'film' => $film,
            'stats' => $stats,
            'filters' => $filters,
            'films' => Film::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Удаление оценки (у оценок нет мягкого удаления — удаляется навсегда) */
    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}
