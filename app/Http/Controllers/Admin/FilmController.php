<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:2155'],
            'age' => ['required', 'integer', 'in:0,6,12,16,18'],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ];
    }

    public function index(Request $request)
    {
        $films = Film::with(['country', 'categories'])
            ->when($request->filled('country_id'), function ($query) use ($request) {
                $query->where('country_id', $request->country_id);
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->whereHas('categories', function ($q) use ($request) {
                    $q->where('categories.id', $request->category_id);
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $countries = Country::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.films.index', compact('films', 'countries', 'categories'));
    }

    public function create()
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.films.form', compact('countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Film::create($data);

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм добавлен');
    }

    public function edit(Film $film)
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.films.form', compact('film', 'countries'));
    }

    public function update(Request $request, Film $film)
    {
        $data = $request->validate($this->rules());

        $film->update($data);

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм изменён');
    }

    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм удалён');
    }
}