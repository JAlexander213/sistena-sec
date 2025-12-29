<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Calificacion;
use App\Models\Alumno;
use App\Models\Materia;
use App\Models\Profesor;

class CalificacionesSeeder extends Seeder
{
    public function run(): void
    {
        $alumnos = Alumno::all();
        $materias = Materia::all();

        foreach ($alumnos as $alumno) {
            $materiasGrado = $materias->where('grado', $alumno->grado);

            foreach ($materiasGrado as $materia) {

                for ($trimestre = 1; $trimestre <= 3; $trimestre++) {
                    Calificacion::create([
                        'alumno_id' => $alumno->id,
                        'materia_id' => $materia->id,
                        'grupo_id' => $alumno->grupos->first()->id, // Asumiendo que el alumno está en un grupo
                        'trimestre' => $trimestre,
                        'calificacion' => rand(6, 10), // Calificaciones entre 6 y 10
                    ]);
                }
            }
        }
    }
}