<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matricula;
use Illuminate\Http\JsonResponse;

class MatriculaController extends Controller
{
    public function index(): JsonResponse
    {
        $matriculas = Matricula::with([
            'estudiante',
            'materia',
        ])->orderBy('id')->get();

        return response()->json([
            'message' => 'Matriculas consultadas correctamente.',
            'data' => $matriculas,
        ], 200);
    }
}
