<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('demo.user_password');

        if (empty($password)) {
            throw new RuntimeException(
                'Configure DEMO_USER_PASSWORD en el archivo .env'
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make($password),
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario@example.test'],
            [
                'name' => 'Usuario de prueba',
                'password' => Hash::make($password),
            ]
        );
    }
}
