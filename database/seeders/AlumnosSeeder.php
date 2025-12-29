<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Alumno;
use App\Models\Grupo;
use Illuminate\Support\Facades\Hash;

class AlumnosSeeder extends Seeder
{
    public function run(): void
    {
        $grupos = Grupo::all();

        $alumnos = [
            ['nombre' => 'Juan', 'apellido' => 'Pérez', 'email' => 'juan.perez@example.com', 'grado' => 1, 'grupo' => 'A', 'tutor_gmail' => 'tutor1@example.com'],
            ['nombre' => 'María', 'apellido' => 'López', 'email' => 'maria.lopez@example.com', 'grado' => 1, 'grupo' => 'A', 'tutor_gmail' => 'tutor2@example.com'],
            ['nombre' => 'Carlos', 'apellido' => 'García', 'email' => 'carlos.garcia@example.com', 'grado' => 1, 'grupo' => 'B', 'tutor_gmail' => 'tutor3@example.com'],
            ['nombre' => 'Ana', 'apellido' => 'Martínez', 'email' => 'ana.martinez.alumno@example.com', 'grado' => 2, 'grupo' => 'A', 'tutor_gmail' => 'tutor4@example.com'],
            ['nombre' => 'José', 'apellido' => 'Hernández', 'email' => 'jose.hernandez@example.com', 'grado' => 2, 'grupo' => 'A', 'tutor_gmail' => 'tutor5@example.com'],
            ['nombre' => 'Laura', 'apellido' => 'Rodríguez', 'email' => 'laura.rodriguez@example.com', 'grado' => 2, 'grupo' => 'B', 'tutor_gmail' => 'tutor6@example.com'],
            ['nombre' => 'Pedro', 'apellido' => 'Sánchez', 'email' => 'pedro.sanchez@example.com', 'grado' => 3, 'grupo' => 'A', 'tutor_gmail' => 'tutor7@example.com'],
            ['nombre' => 'Sofia', 'apellido' => 'Ramírez', 'email' => 'sofia.ramirez@example.com', 'grado' => 3, 'grupo' => 'A', 'tutor_gmail' => 'tutor8@example.com'],
            ['nombre' => 'Miguel', 'apellido' => 'Torres', 'email' => 'miguel.torres@example.com', 'grado' => 3, 'grupo' => 'B', 'tutor_gmail' => 'tutor9@example.com'],
        ];

        foreach ($alumnos as $data) {
            $user = User::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'rol' => 'alumno',
                'status' => true,
            ]);

            $grupo = $grupos->where('grado', $data['grado'])->where('nombre', $data['grupo'])->first();

            Alumno::create([
                'user_id' => $user->id,
                'grado' => $data['grado'],
                'grupo' => $data['grupo'],
                'tutor_gmail' => $data['tutor_gmail'],
            ]);

            // Asignar alumno al grupo
            $user->alumno->grupos()->attach($grupo->id);
        }
    }
}