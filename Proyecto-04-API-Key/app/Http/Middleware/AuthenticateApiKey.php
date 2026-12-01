<?php

namespace App\Http\Middleware;

use App\Models\ApiClient;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-Key');
        if (! is_string($key) || ! preg_match('/\A[a-f0-9]{64}\z/', $key)) {
            return response()->json(['message' => 'Clave de API inválida o ausente.'], 401);
        }

        $client = ApiClient::where('key_hash', hash('sha256', $key))->first();
        if (! $client || ! $client->is_active || ($client->expires_at && $client->expires_at->isPast())) {
            return response()->json(['message' => 'Clave de API inválida o ausente.'], 401);
        }

        $client->update(['last_used_at' => now()]);
        $request->attributes->set('api_client', $client);

        return $next($request);
    }
}
