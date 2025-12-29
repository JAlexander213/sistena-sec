<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use App\Models\Grupo;
use App\Models\Alumno;
use Illuminate\Http\Request;

class ProfesorMateriaController extends Controller
{
    public function index()
    {
        $profesor = auth()->user()->profesor;
        $materias = $profesor->materias;

        return view('profesor.materias.index', compact('materias'));
    }

    public function alumnos(Materia $materia, Grupo $grupo)
    {
        $search = request('search');

        $alumnos = Alumno::whereHas('grupos', fn ($q) =>
            $q->where('grupos.id', $grupo->id)
        )
        ->whereHas('user', function ($q) use ($search) {
            if ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%");
            }
        })
        ->get();

        return view('profesor.materias.alumnos', compact(
            'materia',
            'grupo',
            'alumnos'
        ));
    }
}
