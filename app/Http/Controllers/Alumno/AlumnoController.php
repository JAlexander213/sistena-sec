<?php

namespace App\Http\Controllers\Alumno;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\AlumnoService;
use App\Services\ActivityService;

class AlumnoController extends Controller
{
    public function __construct(
        protected AlumnoService $alumnoService,
        protected ActivityService $activityService
    ) {}

    public function home()
    {
        $activities = $this->activityService->byUser(auth()->id());

        return view('alumno.home', compact('activities'));
    }

    public function calificaciones()
{
    $alumno = auth()->user()->alumno;

    $resultado = $this->alumnoService->boletaDelAlumno($alumno);

    return view('alumno.calificaciones', [
        'alumno'        => $alumno,
        'boleta'        => $resultado['boleta'],
        'reprobadas'    => $resultado['reprobadas'],
        'promedioFinal' => $resultado['promedioFinal'],
    ]);
}

}
