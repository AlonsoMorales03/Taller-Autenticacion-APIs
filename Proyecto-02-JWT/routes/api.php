<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Middleware\JwtAuthentication;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'message' => 'API Academica JWT funcionando correctamente',
        'status' => 'ok',
    ]);
});

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1');

Route::middleware(JwtAuthentication::class)
    ->group(function () {

        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/refresh', [AuthController::class, 'refresh']);

        require __DIR__.'/academicas.php';
    });
