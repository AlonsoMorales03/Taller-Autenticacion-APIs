<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization', '');

        if (! is_string($header) || ! preg_match('/\ABasic +([A-Za-z0-9+\/=]+)\z/iD', $header, $matches)) {
            return $this->unauthorized();
        }

        $decoded = base64_decode($matches[1], true);
        if ($decoded === false || ! str_contains($decoded, ':')) {
            return $this->unauthorized();
        }

        [$email, $password] = explode(':', $decoded, 2);
        if ($email === '' || $password === '') {
            return $this->unauthorized();
        }

        $user = User::where('email', $email)->first();
        if (! $user || ! Hash::check($password, $user->password)) {
            return $this->unauthorized();
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    private function unauthorized(): Response
    {
        return response()->json(['message' => 'Credenciales invalidas.'], 401, [
            'WWW-Authenticate' => 'Basic realm="API Academica", charset="UTF-8"',
        ]);
    }
}
