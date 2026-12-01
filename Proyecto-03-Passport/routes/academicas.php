<?php

use App\Http\Controllers\Api\EstudianteController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\MatriculaController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckToken;

Route::get('/estudiantes', [
    EstudianteController::class, 'index',
])->middleware(CheckToken::using('estudiantes:read'));

Route::get('/estudiantes/{id}', [
    EstudianteController::class, 'show',
])->whereNumber('id')->middleware(CheckToken::using('estudiantes:read'));

Route::post('/estudiantes', [
    EstudianteController::class, 'store',
])->middleware(CheckToken::using('estudiantes:write'));

Route::get('/materias', [
    MateriaController::class, 'index',
])->middleware(CheckToken::using('materias:read'));

Route::get('/matriculas', [
    MatriculaController::class, 'index',
])->middleware(CheckToken::using('matriculas:read'));
