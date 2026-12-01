<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EstudianteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellidos' => fake()->lastName().' '.fake()->lastName(),
            'correo' => fake()->unique()->safeEmail(),
            'identificacion' => fake()->unique()->numerify('#########'),
            'fecha_nacimiento' => fake()
                ->dateTimeBetween('-35 years', '-18 years')
                ->format('Y-m-d'),
        ];
    }
}
