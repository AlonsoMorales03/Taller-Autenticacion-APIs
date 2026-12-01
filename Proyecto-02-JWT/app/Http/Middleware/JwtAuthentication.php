<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthentication
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Token de autenticacion requerido',
            ], 401);
        }

        try {
            Auth::shouldUse('api');

            $user = Auth::guard('api')
                ->setToken($token)
                ->user();

            if (! $user) {
                return response()->json([
                    'message' => 'Token invalido, expirado o revocado',
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token invalido, expirado o revocado',
            ], 401);
        }

        return $next($request);
    }
}
