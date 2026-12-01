<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        $estudiantes = Estudiante::pluck('id');
        $materias = Materia::pluck('id');

        Matricula::factory()->count(15)->state(function () use (
            $estudiantes,
            $materias
        ) {
            return [
                'estudiante_id' => $estudiantes->random(),
                'materia_id' => $materias->random(),
            ];
        })->create();
    }
}
