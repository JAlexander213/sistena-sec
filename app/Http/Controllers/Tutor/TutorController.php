<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Services\ActivityService;
use App\Models\Alumno;
use App\Models\Calificacion;
use Illuminate\Http\Request;
use App\Models\Materia;
use App\Models\Grupo;
use App\Models\Profesor;

class TutorController extends Controller
{
    public function __construct(
        protected ActivityService $activityService
    ) {}

    public function home()
    {
        $activities = $this->activityService->byUser(auth()->id()); // Obtener actividades del usuario autenticado

        return view('tutor.home', compact('activities'));
    }

    public function alumnos()
    {
        $tutor = auth()->user()->tutor;
        $alumnos = $tutor->grupo->alumnos()->with('user')->get();
        $grado = $tutor->grupo->grado;
        $grupo = $tutor->grupo->nombre;

        return view('tutor.alumnos', compact('alumnos', 'grado', 'grupo'));
    }

    public function boleta(Alumno $alumno)
    {
        // Verificar que el alumno pertenece al grupo del tutor
        $tutor = auth()->user()->tutor;
        if (!$tutor->grupo->alumnos()->where('alumno_id', $alumno->id)->exists()) {
            abort(403);
        }

        // Obtener el grado del alumno
        $grado = $alumno->grado;

        // Obtener todas las materias del grado del alumno
        $materias = Materia::where('grado', $grado)->get();

        // Inicializar array para la boleta
        $boleta = [];
        $reprobadas = [];
        $promedioFinal = 0;
        $totalMaterias = 0;

        // Para cada materia, calcular las calificaciones
        foreach ($materias as $materia) {
            // Obtener calificaciones del alumno en esta materia, agrupadas por trimestre
            $califs = Calificacion::where('alumno_id', $alumno->id)
                ->where('materia_id', $materia->id)
                ->get()
                ->keyBy('trimestre');

            // Extraer calificaciones por trimestre
            $trim1 = $califs->get(1)?->calificacion ?? null;
            $trim2 = $califs->get(2)?->calificacion ?? null;
            $trim3 = $califs->get(3)?->calificacion ?? null;

            // Calcular promedio si hay calificaciones
            $promedio = null;
            if ($trim1 && $trim2 && $trim3) {
                $promedio = round(($trim1 + $trim2 + $trim3) / 3, 1); 
            }

            // Agregar a la boleta
            $boleta[] = [
                'materia' => $materia->nombre,
                'trim1' => $trim1,
                'trim2' => $trim2,
                'trim3' => $trim3,
                'promedio' => $promedio,
            ];

            // Si reprobó, agregar a reprobadas
            if ($promedio && $promedio < 6) {
                $reprobadas[] = $materia->nombre;
            }

            // Sumar para promedio final
            if ($promedio) {
                $promedioFinal += $promedio;
                $totalMaterias++;
            }
        }

        // Calcular promedio final
        $promedioFinal = $totalMaterias > 0 ? round($promedioFinal / $totalMaterias, 1) : null; //round redondea a un decimal

        // Retornar vista con datos
        return view('tutor.boleta', compact('alumno', 'boleta', 'reprobadas', 'promedioFinal')); // Pasar variables a la vista
    }
}
