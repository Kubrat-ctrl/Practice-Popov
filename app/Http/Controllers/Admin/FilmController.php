<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /** Допустимые возрастные ограничения */
    private const AGES = [0, 6, 12, 16, 18];

    /** Список фильмов с фильтрами (страна, жанр) и пагинацией */
    public function index(Request $request)
    {
        $filmsQuery = Film::with(['country', 'categories'])->orderByDesc('id');

        if ($request->filled('country_id')) {
            $filmsQuery->where('country_id', $request->integer('country_id'));
        }

        if ($request->filled('category_id')) {
            $categoryId = $request->integer('category_id');
            $filmsQuery->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        return view('admin.films.index', [
            'films' => $filmsQuery->paginate(10)->withQueryString(),
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Форма добавления */
    public function create()
    {
        return view('admin.films.form', [
            'countries' => Country::orderBy('name')->get(),
            'ages' => self::AGES,
        ]);
    }

    /** Сохранение нового фильма */
    public function store(Request $request): RedirectResponse
    {
        Film::create($this->validated($request));

        return redirect()->route('admin.films.index')->with('success', 'Фильм добавлен.');
    }

    /** Форма изменения */
    public function edit(Film $film)
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
            'ages' => self::AGES,
        ]);
    }

    /** Сохранение изменений */
    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.index')->with('success', 'Фильм изменён.');
    }

    /** Удаление (мягкое, SoftDeletes) */
    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'between:1901,2155'],
            'age' => ['required', 'integer', 'in:' . implode(',', self::AGES)],
            'link_img' => ['nullable', 'string', 'max:255'],
            'link_kinopoisk' => ['nullable', 'string', 'max:255'],
            'link_video' => ['required', 'string', 'max:255'],
        ]);
    }
}
