<?php

use App\Http\Controllers\Api\AuthenticatedUserController;
use App\Http\Controllers\Api\TokenRevocationController;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'message' => 'API Academica funcionando correctamente',
        'status' => 'ok',
    ]);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/me', AuthenticatedUserController::class);
    Route::post('/logout', TokenRevocationController::class);

    require __DIR__.'/academicas.php';
});
