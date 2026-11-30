<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwner;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Support\Iso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserReviewController extends Controller
{
    use ResolvesOwner;

    private function format(Review $review): array
    {
        return [
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => Iso::date($review->created_at),
        ];
    }

    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwner($request, $userId);

        if ($user instanceof JsonResponse) {
            return $user;
        }

        $reviews = $user->reviews()
            ->with(['film' => fn ($q) => $q->withTrashed()])
            ->orderBy('id')
            ->get();

        return response()->json([
            'reviews' => $reviews->map(fn ($review) => $this->format($review))->values(),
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
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $review = Review::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'message' => $data['message'],
            'is_approved' => 0,
        ])->load('film');

        return response()->json($this->format($review), 201);
    }

    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->resolveOwner($request, $userId);

        if ($user instanceof JsonResponse) {
            return $user;
        }

        $review = $user->reviews()->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }
}