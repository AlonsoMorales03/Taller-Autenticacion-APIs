<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEstudianteRequest;
use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Estudiantes consultados correctamente.',
            'data' => Estudiante::orderBy('id')->get(),
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $estudiante = Estudiante::find($id);

        if (! $estudiante) {
            return response()->json([
                'message' => 'Estudiante no encontrado.',
            ], 404);
        }

        return response()->json([
            'message' => 'Estudiante consultado correctamente.',
            'data' => $estudiante,
        ], 200);
    }

    public function store(
        StoreEstudianteRequest $request
    ): JsonResponse {
        $estudiante = Estudiante::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Estudiante registrado correctamente.',
            'data' => $estudiante,
        ], 201);
    }
}
