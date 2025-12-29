<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\Profesor;

class ProfesorService
{
    /**
     * Lista de profesores (admin)
     */
    public function list()
    {
        return Profesor::with('user')
            ->latest()
            ->paginate(20);
    }

    /**
     * Obtener SOLO los alumnos que pertenecen
     * a los grupos asignados al profesor
     * Usa whereHas para filtrar alumnos por grupos donde el profesor está asignado
     */
    public function alumnosDelProfesor(Profesor $profesor, $search = null)
    {
        return Alumno::whereHas('grupos', function ($q) use ($profesor) {
            // Filtrar grupos donde el profesor está asignado via grupo_profesor
            $q->whereHas('profesores', function ($qp) use ($profesor) {
                $qp->where('profesores.id', $profesor->id);
            });
        })
            ->with('user') // Cargar relación con user para nombre/apellido
            ->when($search, function ($q) use ($search) {
                // Si hay búsqueda, filtrar por nombre o apellido del user
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellido', 'like', "%{$search}%");
                });
            })
            ->get();
    }

    /**
     * Obtener las materias asignadas al profesor con sus grupos y alumnos
     */
    public function materiasConGruposYAlumnos(Profesor $profesor)
    {
        return $profesor->materias()->with('grupos.alumnos.user')->get();
    }
}
