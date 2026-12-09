<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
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

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            // Себя и свои подкатегории родителем выбрать нельзя
            'parents' => Category::whereNotIn('id', $category->forbiddenParentIds())->orderBy('name')->get(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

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
}
