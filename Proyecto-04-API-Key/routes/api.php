<?php

use App\Http\Middleware\AuthenticateApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'message' => 'API Academica funcionando correctamente',
        'status' => 'ok',
    ]);
});

Route::middleware(AuthenticateApiKey::class)->group(function () {
    Route::get('/me', function (Request $request) {
        $client = $request->attributes->get('api_client');

        return response()->json(['data' => ['id' => $client->id, 'name' => $client->name]]);
    });
    require __DIR__.'/academicas.php';
});
