<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where(
            'email',
            $credentials['email']
        )->first();

        if (! $user || ! Hash::check(
            $credentials['password'],
            $user->password
        )) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        $token = $user->createToken(
            'bruno-token',
            ['*'],
            now()->addHour()
        )->plainTextToken;

        return response()->json([
            'message' => 'Autenticacion exitosa.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'expires_in' => 3600,
            'data' => $user,
        ], 200);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Usuario autenticado.',
            'data' => $request->user(),
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return response()->json([
                'message' => 'Token personal requerido.',
            ], 401);
        }

        $token->delete();

        return response()->json([
            'message' => 'Sesion cerrada correctamente.',
        ], 200);
    }
}
