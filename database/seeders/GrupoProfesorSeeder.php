<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profesor;
use App\Models\Grupo;
use App\Models\Materia;
use Illuminate\Support\Facades\DB;

class GrupoProfesorSeeder extends Seeder
{
    public function run(): void
    {
        $profesores = Profesor::all();
        $grupos = Grupo::all();
        $materias = Materia::all();

        foreach ($grupos as $grupo) {
            foreach ($materias->where('grado', $grupo->grado) as $materia) {
                $profesor = $profesores->where('especialidad', 'like', '%' . explode(' ', $materia->nombre)[0] . '%')->first();
                if ($profesor) {
                    DB::table('grupo_profesor')->insert([
                        'grupo_id' => $grupo->id,
                        'profesor_id' => $profesor->id,
                        'materia_id' => $materia->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}