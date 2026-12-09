<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmFilterRequest;
use App\Http\Requests\Admin\FilmRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FilmController extends Controller
{
    /** Список фильмов с фильтрацией по стране и жанру и пагинацией */
    public function index(FilmFilterRequest $request): View
    {
        $filters = $request->validated();

        $films = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'grade')
            // when() добавляет условие, только если фильтр задан
            ->when($filters['country_id'] ?? null, fn ($q, $id) => $q->where('country_id', $id))
            ->when($filters['category_id'] ?? null, fn ($q, $id) => $q->whereHas(
                'categories', fn ($c) => $c->where('categories.id', $id)
            ))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest('id')
            ->paginate(10)
            ->withQueryString(); // фильтры сохраняются при переходе по страницам

        return view('admin.films.index', [
            'films' => $films,
            'filters' => $filters,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Детали фильма */
    public function show(Film $film): View
    {
        $film->load(['country', 'categories'])
            ->loadCount(['reviews', 'ratings'])
            ->loadAvg('ratings', 'grade');

        $pendingReviews = $film->reviews()->where('is_approved', false)->count();

        return view('admin.films.show', compact('film', 'pendingReviews'));
    }

    public function create(): View
    {
        return view('admin.films.form', [
            'film' => new Film(['age' => 0]),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function store(FilmRequest $request): RedirectResponse
    {
        $film = Film::create($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен');
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function update(FilmRequest $request, Film $film): RedirectResponse
    {
        $film->update($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм изменён');
    }

    /** Мягкое удаление (SoftDeletes) */
    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', "Фильм «{$film->name}» удалён");
    }
}
