<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        Materia::insert([
            [
                'codigo' => 'ITI-621',
                'nombre' => 'Tecnologias y Sistemas Web III',
                'creditos' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'ITI-622',
                'nombre' => 'Bases de Datos',
                'creditos' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'ITI-623',
                'nombre' => 'Redes de Computadoras',
                'creditos' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'ITI-624',
                'nombre' => 'Seguridad Informatica',
                'creditos' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'ITI-625',
                'nombre' => 'Ingenieria de Software',
                'creditos' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
