<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;

/**
 * Главная страница админки: счётчики, топ фильмов по рейтингу и очередь модерации отзывов.
 * Один экшен — поэтому контроллер «invokable» (метод __invoke).
 */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'films' => Film::count(),
            'categories' => Category::count(),
            'users' => User::count(),
            'pending' => Review::where('is_approved', false)->count(),
        ];

        // Топ-5 фильмов: средняя оценка, при равенстве — у кого больше оценок
        $topFilms = Film::with('country')
            ->withAvg('ratings', 'grade')
            ->withCount('ratings')
            ->whereHas('ratings')
            ->orderByDesc('ratings_avg_grade')
            ->orderByDesc('ratings_count')
            ->take(5)
            ->get();

        // Очередь модерации: самые свежие неодобренные отзывы
        $pendingReviews = Review::with(['user', 'film'])
            ->where('is_approved', false)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'topFilms', 'pendingReviews'));
    }
}
