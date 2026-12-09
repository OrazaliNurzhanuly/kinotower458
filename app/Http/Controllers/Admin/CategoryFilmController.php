<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AttachCategoryRequest;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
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
    public function store(AttachCategoryRequest $request, Film $film): RedirectResponse
    {
        $film->categories()->attach($request->validated('category_id'));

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
