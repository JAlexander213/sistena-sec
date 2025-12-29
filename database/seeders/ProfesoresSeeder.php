<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profesor;
use Illuminate\Support\Facades\Hash;

class ProfesoresSeeder extends Seeder
{
    public function run(): void
    {
        $profesores = [
            [
                'nombre' => 'María',
                'apellido' => 'García',
                'email' => 'maria.garcia@example.com',
                'especialidad' => 'Matemáticas',
            ],
            [
                'nombre' => 'José',
                'apellido' => 'López',
                'email' => 'jose.lopez@example.com',
                'especialidad' => 'Español',
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'Martínez',
                'email' => 'ana.martinez@example.com',
                'especialidad' => 'Ciencias',
            ],
            [
                'nombre' => 'Carlos',
                'apellido' => 'Hernández',
                'email' => 'carlos.hernandez@example.com',
                'especialidad' => 'Historia',
            ],
            [
                'nombre' => 'Laura',
                'apellido' => 'Pérez',
                'email' => 'laura.perez@example.com',
                'especialidad' => 'Inglés',
            ],
        ];

        foreach ($profesores as $data) {
            $user = User::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'rol' => 'profesor',
                'status' => true,
            ]);

            Profesor::create([
                'user_id' => $user->id,
                'especialidad' => $data['especialidad'],
            ]);
        }
    }
}