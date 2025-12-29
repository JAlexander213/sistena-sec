<?php

namespace App\Services;

use App\Models\Alumno;

class AlumnoService
{
    /**
     * Obtener boleta completa del alumno
     */
    public function boletaDelAlumno(Alumno $alumno): array
    {
        $calificaciones = $alumno->calificaciones()
            ->with('materia')
            ->orderBy('materia_id')
            ->orderBy('trimestre')
            ->get()
            ->groupBy([
                fn($c) => $c->materia->nombre,
                'trimestre'
            ]);

        $boleta = [];
        $reprobadas = [];
        $promedioFinal = 0;
        $totalMaterias = 0;

        foreach ($calificaciones as $materia => $trimestres) {

            $trim1 = $trim2 = $trim3 = null;
            $sum = 0;
            $count = 0;

            foreach ($trimestres as $trim => $califs) {
                $calif = $califs->first()->calificacion ?? null;

                if ($trim == 1) $trim1 = $calif;
                if ($trim == 2) $trim2 = $calif;
                if ($trim == 3) $trim3 = $calif;

                if ($calif !== null) {
                    $sum += $calif;
                    $count++;
                }
            }

            $promedio = $count > 0 ? round($sum / $count, 1) : null;

            $boleta[] = [
                'materia' => $materia,
                'trim1' => $trim1,
                'trim2' => $trim2,
                'trim3' => $trim3,
                'promedio' => $promedio
            ];

            if ($promedio !== null && $promedio < 6) {
                $reprobadas[] = $materia;
            }

            if ($promedio !== null) {
                $promedioFinal += $promedio;
                $totalMaterias++;
            }
        }

        return [
            'boleta' => $boleta,
            'reprobadas' => $reprobadas,
            'promedioFinal' => $totalMaterias > 0
                ? round($promedioFinal / $totalMaterias, 1)
                : 'N/A'
        ];
    }
}
