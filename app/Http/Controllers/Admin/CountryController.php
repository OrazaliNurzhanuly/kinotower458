<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:countries,name'],
        ], $this->messages());

        Country::create($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена');
    }

    /** Форма изменения */
    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    /** Сохранение изменений */
    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate([
            // ignore — чтобы страна не конфликтовала сама с собой при проверке уникальности
            'name' => ['required', 'string', 'max:100', Rule::unique('countries', 'name')->ignore($country)],
        ], $this->messages());

        $country->update($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна изменена');
    }

    /** Удаление; у фильмов этой страны country_id станет NULL (nullOnDelete в миграции) */
    public function destroy(Country $country): RedirectResponse
    {
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Введите название страны',
            'name.max' => 'Не длиннее :max символов',
            'name.unique' => 'Такая страна уже есть',
        ];
    }
}
