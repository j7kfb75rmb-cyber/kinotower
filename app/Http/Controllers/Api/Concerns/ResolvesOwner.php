<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait ResolvesOwner
{
    protected function resolveOwner(Request $request, string $userId): User|JsonResponse
    {
        $user = User::find($userId);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($request->user()->id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $user;
    }
}