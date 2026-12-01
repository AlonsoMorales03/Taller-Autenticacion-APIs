<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthenticatedUserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user('api');

        return response()->json([
            'message' => 'Identidad consultada correctamente.',
            'data' => $user?->only(['id', 'name', 'email']),
        ]);
    }
}
