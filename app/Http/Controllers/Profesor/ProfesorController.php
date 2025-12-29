<?php

namespace App\Http\Controllers\Profesor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ProfesorService;
use App\Services\ActivityService;
use App\Models\Materia;
use App\Models\Grupo;
use App\Models\Alumno;
use App\Models\Calificacion;

class ProfesorController extends Controller
{
    public function __construct(
        protected ProfesorService $profesorService,
        protected ActivityService $activityService
    ) {}

    public function home()
    {
        $activities = $this->activityService->byUser(auth()->id());

        return view('profesor.home', compact('activities'));
    }

    public function alumnos(Request $request)
    {
        $profesor = auth()->user()->profesor;

        $materias = $this->profesorService->materiasConGruposYAlumnos($profesor);

        return view('profesor.alumnos', compact('materias'));
    }

    public function calificaciones(Request $request, Materia $materia, Grupo $grupo, Alumno $alumno)
    {
        $profesor = auth()->user()->profesor;

        // Verificar que el profesor enseña esta materia en este grupo
        if (!$profesor->materias()->where('materias.id', $materia->id)->wherePivot('grupo_id', $grupo->id)->exists()) {
            abort(403, 'No autorizado');
        }

        if ($request->isMethod('post')) {
            for ($i = 1; $i <= 3; $i++) {
                $calif = $request->input("trimestre_$i");
                if ($calif !== null && $calif !== '') {
                    Calificacion::updateOrCreate(
                        [
                            'alumno_id' => $alumno->id,
                            'materia_id' => $materia->id,
                            'grupo_id' => $grupo->id,
                            'trimestre' => $i
                        ],
                        ['calificacion' => $calif]
                    );
                }
            }
            $this->activityService->log(
                'Calificaciones actualizadas',
                "Se actualizaron calificaciones de {$alumno->user->nombre} {$alumno->user->apellido} en {$materia->nombre} - Grupo {$grupo->nombre}"
            );
            return redirect()->back()->with('success', 'Calificaciones actualizadas');
        }

        $califs = Calificacion::where('alumno_id', $alumno->id)
            ->where('materia_id', $materia->id)
            ->where('grupo_id', $grupo->id)
            ->pluck('calificacion', 'trimestre');

        $promedio = $califs->avg();

        return view('profesor.calificaciones', compact('materia', 'grupo', 'alumno', 'califs', 'promedio'));
    }
}
