<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwner;
use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Support\Iso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserRatingController extends Controller
{
    use ResolvesOwner;

    private function format(Rating $rating): array
    {
        return [
            'id' => $rating->id,
            'film' => [
                'id' => $rating->film->id,
                'name' => $rating->film->name,
            ],
            'score' => (int) $rating->ball,
            'created_at' => Iso::date($rating->created_at),
        ];
    }

    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwner($request, $userId);

        if ($user instanceof JsonResponse) {
            return $user;
        }

        $ratings = $user->ratings()
            ->with(['film' => fn ($q) => $q->withTrashed()])
            ->orderBy('id')
            ->get();

        return response()->json([
            'ratings' => $ratings->map(fn ($rating) => $this->format($rating))->values(),
        ]);
    }

    public function store(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwner($request, $userId);

        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'film_id' => [
                'required', 'integer',
                Rule::exists('films', 'id')->whereNull('deleted_at'),
            ],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = Rating::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'ball' => $data['ball'],
        ])->load('film');

        return response()->json($this->format($rating), 201);
    }

    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->resolveOwner($request, $userId);

        if ($user instanceof JsonResponse) {
            return $user;
        }

        $rating = $user->ratings()->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }
}