<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ApiClientFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->company(), 'key_hash' => hash('sha256', bin2hex(random_bytes(32))), 'is_active' => true];
    }
}
