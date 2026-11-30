<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;

class CategoryFilmController extends Controller
{
    public function index(Film $film)
    {
        $categories = $film->categories()->orderBy('name')->get();

        return view('admin.film_categories.index', compact('film', 'categories'));
    }

    public function create(Film $film)
    {
        $attached = $film->categories()->pluck('categories.id');

        $categories = Category::whereNotIn('id', $attached)
            ->orderBy('name')
            ->get();

        return view('admin.film_categories.create', compact('film', 'categories'));
    }

    public function store(Request $request, Film $film)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму');
    }

    public function destroy(Film $film, string $category)
    {
        $film->categories()->detach($category);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр убран у фильма');
    }
}