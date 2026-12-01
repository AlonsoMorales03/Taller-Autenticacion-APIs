<?php

use App\Http\Middleware\PendingAuthentication;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'message' => 'API Academica funcionando correctamente',
        'status' => 'ok',
    ]);
});

Route::middleware(PendingAuthentication::class)
    ->group(function () {
        require __DIR__.'/academicas.php';
    });
