<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PendingAuthentication
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        return response()->json([
            'message' => 'Mecanismo de autenticacion pendiente de implementar.',
        ], 401);
    }
}
