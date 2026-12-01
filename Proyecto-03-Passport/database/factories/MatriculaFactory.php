<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Database\Eloquent\Factories\Factory;

class MatriculaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'materia_id' => Materia::factory(),
            'periodo' => 'III-2026',
            'fecha_matricula' => fake()->dateTimeBetween(
                '-3 months',
                'now'
            )->format('Y-m-d'),
        ];
    }
}
