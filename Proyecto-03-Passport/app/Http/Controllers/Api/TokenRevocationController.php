<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\AccessToken;

class TokenRevocationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $accessToken = $request->user('api')?->token();

        abort_unless($accessToken instanceof AccessToken, 401, 'Token de acceso no valido.');

        DB::transaction(function () use ($accessToken): void {
            $accessToken->refreshToken?->revoke();
            $accessToken->revoke();
        });

        return response()->json([
            'message' => 'Token de acceso y refresh token revocados correctamente.',
        ]);
    }
}
