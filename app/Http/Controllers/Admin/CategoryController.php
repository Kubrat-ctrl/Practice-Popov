<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /** Список жанров */
    public function index()
    {
        $categories = Category::with('parent')->orderBy('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /** Форма добавления */
    public function create()
    {
        $parents = Category::orderBy('name')->get();

        return view('admin.categories.form', compact('parents'));
    }

    /** Сохранение нового жанра */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150',
                Rule::unique('categories', 'name')->whereNull('deleted_at')],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ]);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    /** Форма изменения */
    public function edit(Category $category)
    {
        // Родителем нельзя выбрать саму категорию
        $parents = Category::where('id', '!=', $category->id)->orderBy('name')->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    /** Сохранение изменений */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150',
                Rule::unique('categories', 'name')->whereNull('deleted_at')->ignore($category->id)],
            'parent_id' => ['nullable', 'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn([$category->id])],
        ]);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр изменён.');
    }

    /** Удаление (мягкое, SoftDeletes) */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Нельзя удалить жанр: у него есть вложенные жанры.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён.');
    }
}
