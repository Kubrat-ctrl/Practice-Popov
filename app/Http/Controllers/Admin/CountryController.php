<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountryController extends Controller
{
    /** Список стран */
    public function index()
    {
        $countries = Country::orderBy('id')->paginate(10);

        return view('admin.countries.index', compact('countries'));
    }

    /** Форма добавления */
    public function create()
    {
        return view('admin.countries.form');
    }

    /** Сохранение новой страны */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name'],
        ]);

        Country::create($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена.');
    }

    /** Форма изменения */
    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    /** Сохранение изменений */
    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('countries', 'name')->ignore($country->id)],
        ]);

        $country->update($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна изменена.');
    }

    /** Удаление */
    public function destroy(Country $country): RedirectResponse
    {
        if ($country->films()->exists()) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Нельзя удалить страну: к ней привязаны фильмы.');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена.');
    }
}
