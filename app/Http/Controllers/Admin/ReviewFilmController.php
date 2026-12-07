<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    /**
     * Все отзывы или отзывы выбранного фильма (?film_id=…).
     * Дополнительный фильтр status: pending — на модерации, approved — одобренные.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'film_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:pending,approved'],
        ]);

        $film = isset($filters['film_id']) ? Film::withTrashed()->find($filters['film_id']) : null;

        $reviews = Review::with([
                'film' => fn ($q) => $q->withTrashed(),
                'user' => fn ($q) => $q->withTrashed(), // автор мог быть удалён
            ])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->when(($filters['status'] ?? null) === 'pending', fn ($q) => $q->where('is_approved', false))
            ->when(($filters['status'] ?? null) === 'approved', fn ($q) => $q->where('is_approved', true))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'film' => $film,
            'filters' => $filters,
            'films' => Film::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Одобрение отзыва */
    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Отзыв одобрен');
    }

    /** Удаление отзыва (мягкое, SoftDeletes) */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}
