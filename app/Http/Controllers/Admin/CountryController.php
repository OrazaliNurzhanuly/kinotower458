<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CountryController extends Controller
{
    /** Список стран */
    public function index(): View
    {
        $countries = Country::withCount('films')->orderBy('name')->paginate(15);

        return view('admin.countries.index', compact('countries'));
    }

    /** Форма добавления (та же форма, что и для изменения) */
    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    /** Сохранение новой страны */
    public function store(CountryRequest $request): RedirectResponse
    {
        Country::create($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена');
    }

    /** Форма изменения */
    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    /** Сохранение изменений */
    public function update(CountryRequest $request, Country $country): RedirectResponse
    {
        $country->update($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Страна изменена');
    }

    /** Удаление; у фильмов этой страны country_id станет NULL (nullOnDelete в миграции) */
    public function destroy(Country $country): RedirectResponse
    {
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена');
    }
}
