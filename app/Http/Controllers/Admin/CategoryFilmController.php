<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Жанры конкретного фильма (связующая таблица categories_films).
 * Вложенный ресурс: /admin/films/{film}/categories
 */
class CategoryFilmController extends Controller
{
    /** Список жанров фильма */
    public function index(Film $film): View
    {
        $film->load(['categories' => fn ($q) => $q->orderBy('name')]);

        return view('admin.film-categories.index', compact('film'));
    }

    /** Форма добавления жанра: в списке только жанры, которых у фильма ещё нет */
    public function create(Film $film): View
    {
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.film-categories.create', compact('film', 'categories'));
    }

    /** Добавление жанра к фильму — запись в categories_films */
    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                // жанр ещё не привязан к этому фильму
                Rule::unique('categories_films')->where('film_id', $film->id),
            ],
        ], [
            'category_id.required' => 'Выберите жанр',
            'category_id.exists' => 'Жанр не найден',
            'category_id.unique' => 'Этот жанр уже есть у фильма',
        ]);

        $film->categories()->attach($data['category_id']);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр добавлен к фильму');
    }

    /** Удаление жанра у фильма: удаляется только связь, сам жанр остаётся */
    public function destroy(Film $film, Category $category): RedirectResponse
    {
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', "Жанр «{$category->name}» убран у фильма");
    }
}
