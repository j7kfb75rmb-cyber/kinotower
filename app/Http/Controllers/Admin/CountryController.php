<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('id')->paginate(10);

        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);

        Country::create($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна добавлена');
    }

    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);

        $country->update($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна изменена');
    }

    public function destroy(Country $country)
    {
        try {
            $country->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Нельзя удалить страну: к ней привязаны фильмы');
        }

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна удалена');
    }
}