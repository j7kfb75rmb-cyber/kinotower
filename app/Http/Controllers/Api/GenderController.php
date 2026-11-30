<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

class GenderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'genders' => Gender::orderBy('id')->get(['id', 'name']),
        ]);
    }
}