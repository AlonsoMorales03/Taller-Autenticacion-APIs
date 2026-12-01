<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\JsonResponse;

class MateriaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Materias consultadas correctamente.',
            'data' => Materia::orderBy('id')->get(),
        ], 200);
    }
}
