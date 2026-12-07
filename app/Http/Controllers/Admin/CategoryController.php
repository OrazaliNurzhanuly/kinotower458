<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Жанры фильмов (таблица categories) */
class CategoryController extends Controller
{
    /** Список жанров */
    public function index(): View
    {
        $categories = Category::with('parent')
            ->withCount('films')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            // Себя и свои подкатегории родителем выбрать нельзя
            'parents' => Category::whereNotIn('id', $this->forbiddenParentIds($category))->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate($this->rules($category), $this->messages());

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр изменён');
    }

    /**
     * Мягкое удаление (SoftDeletes): запись остаётся в БД с заполненным deleted_at.
     * Подкатегории делаем жанрами верхнего уровня, чтобы они не ссылались на удалённый жанр.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->children()->update(['parent_id' => null]);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён');
    }

    private function rules(?Category $category = null): array
    {
        $parentRules = ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')];

        if ($category) {
            $parentRules[] = Rule::notIn($this->forbiddenParentIds($category));
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => $parentRules,
        ];
    }

    /** id самой категории и её прямых подкатегорий — чтобы не получилось цикла */
    private function forbiddenParentIds(Category $category): array
    {
        return $category->children()->pluck('id')->push($category->id)->all();
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Введите название жанра',
            'name.max' => 'Не длиннее :max символов',
            'parent_id.exists' => 'Родительский жанр не найден',
            'parent_id.not_in' => 'Нельзя выбрать этот жанр родителем',
        ];
    }
}
