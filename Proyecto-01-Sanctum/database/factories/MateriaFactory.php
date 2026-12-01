<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MateriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('ITI-###'),
            'nombre' => fake()->randomElement([
                'Programacion',
                'Bases de Datos',
                'Sistemas Web',
                'Redes',
                'Seguridad Informatica',
            ]),
            'creditos' => fake()->numberBetween(2, 5),
        ];
    }
}
