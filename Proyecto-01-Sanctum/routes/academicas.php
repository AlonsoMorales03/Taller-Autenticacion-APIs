<?php

use App\Http\Controllers\Api\EstudianteController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\MatriculaController;
use Illuminate\Support\Facades\Route;

Route::get('/estudiantes', [
    EstudianteController::class, 'index',
]);

Route::get('/estudiantes/{id}', [
    EstudianteController::class, 'show',
])->whereNumber('id');

Route::post('/estudiantes', [
    EstudianteController::class, 'store',
]);

Route::get('/materias', [
    MateriaController::class, 'index',
]);

Route::get('/matriculas', [
    MatriculaController::class, 'index',
]);
