<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\OAuth\LibraryAuthorizationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('oauth')->name('oauth.')->group(function () {
    Route::get('/demo', [LibraryAuthorizationController::class, 'index'])->name('demo');
    Route::get('/redirect', [LibraryAuthorizationController::class, 'redirect'])->name('redirect');
    Route::get('/callback', [LibraryAuthorizationController::class, 'callback'])->name('callback');
    Route::post('/demo/me', [LibraryAuthorizationController::class, 'identity'])->name('identity');
    Route::post('/demo/refresh', [LibraryAuthorizationController::class, 'refresh'])->name('refresh');
    Route::post('/demo/revoke', [LibraryAuthorizationController::class, 'revoke'])->name('revoke');
});
