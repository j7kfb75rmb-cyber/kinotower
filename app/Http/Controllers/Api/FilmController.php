<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FilmResource;
use App\Models\Film;
use App\Support\Iso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    private function baseQuery()
    {
        return Film::query()
            ->with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', 1)]);
    }

    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $size = max(1, (int) $request->query('size', 10));

        $sortBy = $request->query('sortBy');
        $sortBy = in_array($sortBy, ['name', 'year', 'rating'], true) ? $sortBy : 'name';
        $sortDir = strtolower((string) $request->query('sortDir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $column = [
            'name' => 'name',
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
        ][$sortBy];

        $category = (int) $request->query('category', 0);
        $country = (int) $request->query('country', 0);
        $search = $request->query('search');

        $films = $this->baseQuery()
            ->when($category > 0, fn ($q) => $q->whereHas(
                'categories',
                fn ($c) => $c->where('categories.id', $category)
            ))
            ->when($country > 0, fn ($q) => $q->where('country_id', $country))
            ->when(filled($search), fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderBy($column, $sortDir)
            ->orderBy('id')
            ->paginate($size, ['*'], 'page', $page);

        return response()->json([
            'page' => $films->currentPage(),
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => FilmResource::collection($films->items()),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $film = $this->baseQuery()->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json(new FilmResource($film));
    }

    public function reviews(string $id): JsonResponse
    {
        $film = Film::find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', 1)
            ->with(['user' => fn ($q) => $q->withTrashed()])
            ->orderBy('id')
            ->get();

        return response()->json([
            'reviews' => $reviews->map(fn ($review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => Iso::date($review->created_at),
            ])->values(),
        ]);
    }
}