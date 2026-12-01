<?php

use App\Http\Middleware\BasicAuthentication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'message' => 'API Academica funcionando correctamente',
        'status' => 'ok',
    ]);
});

Route::middleware(BasicAuthentication::class)
    ->group(function () {
        Route::get('/me', function (Request $request) {
            return response()->json([
                'data' => $request->user()->only(['id', 'name', 'email']),
            ]);
        });

        require __DIR__.'/academicas.php';
    });
