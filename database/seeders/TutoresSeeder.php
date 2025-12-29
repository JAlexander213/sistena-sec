<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tutor;
use App\Models\Grupo;
use Illuminate\Support\Facades\Hash;

class TutoresSeeder extends Seeder
{
    public function run(): void
    {
        $grupos = Grupo::all();

        $tutores = [
            ['nombre' => 'Elena', 'apellido' => 'Vázquez', 'email' => 'elena.vazquez@example.com', 'grado' => 1, 'grupo' => 'A'],
            ['nombre' => 'Roberto', 'apellido' => 'Jiménez', 'email' => 'roberto.jimenez@example.com', 'grado' => 1, 'grupo' => 'B'],
            ['nombre' => 'Patricia', 'apellido' => 'Morales', 'email' => 'patricia.morales@example.com', 'grado' => 2, 'grupo' => 'A'],
            ['nombre' => 'Fernando', 'apellido' => 'Ortiz', 'email' => 'fernando.ortiz@example.com', 'grado' => 2, 'grupo' => 'B'],
            ['nombre' => 'Carmen', 'apellido' => 'Gutiérrez', 'email' => 'carmen.gutierrez@example.com', 'grado' => 3, 'grupo' => 'A'],
            ['nombre' => 'Antonio', 'apellido' => 'Ruiz', 'email' => 'antonio.ruiz@example.com', 'grado' => 3, 'grupo' => 'B'],
        ];

        foreach ($tutores as $data) {
            $user = User::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'rol' => 'tutor',
                'status' => true,
            ]);

            $grupo = $grupos->where('grado', $data['grado'])->where('nombre', $data['grupo'])->first();

            Tutor::create([
                'user_id' => $user->id,
                'grupo_id' => $grupo->id,
            ]);
        }
    }
}