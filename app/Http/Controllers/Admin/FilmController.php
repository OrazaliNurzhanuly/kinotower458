<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FilmController extends Controller
{
    /** Допустимые возрастные ограничения */
    public const AGES = [0, 6, 12, 16, 18];

    /** Список фильмов с фильтрацией по стране и жанру и пагинацией */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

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

    public function store(Request $request): RedirectResponse
    {
        $film = Film::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен');
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($request->validate($this->rules(), $this->messages()));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм изменён');
    }

    /** Мягкое удаление (SoftDeletes) */
    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', "Фильм «{$film->name}» удалён");
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:1000'],
            // тип YEAR в MySQL хранит 1901–2155
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:'.(now()->year + 5)],
            'age' => ['required', 'integer', Rule::in(self::AGES)],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['required', 'url:http,https', 'max:255'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => 'Поле обязательно',
            'integer' => 'Нужно целое число',
            'url' => 'Нужна ссылка вида https://...',
            'duration.min' => 'Длительность — от :min минуты',
            'duration.max' => 'Длительность — не больше :max минут',
            'year_of_issue.min' => 'Год — не раньше :min',
            'year_of_issue.max' => 'Год — не позже :max',
            'age.in' => 'Выберите ограничение из списка',
            'country_id.exists' => 'Страна не найдена',
            'max' => 'Не длиннее :max символов',
        ];
    }
}
