<?php

namespace App\Observers;

use App\Models\User;

use App\Models\Profesor;
use App\Models\Alumno;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        if ($user->rol === 'alumno') {
            // Crear un registro en la tabla alumnos
            $user->alumno()->create([]); //aplicamos el método alumno() del modelo User
        } elseif ($user->rol === 'profesor') {
            // Crear un registro en la tabla profesores
            $user->profesor()->create([]); //aplicamos el método profesor() del modelo User
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        if ($user->rol === 'alumno') {
            // Actualizar el registro en la tabla alumnos
            $user->alumno()->update([]); //aplicamos el método alumno() del modelo User
        } elseif ($user->rol === 'profesor') {
            // Actualizar el registro en la tabla profesores
            $user->profesor()->update([]); //aplicamos el método profesor() del modelo User
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        if ($user->rol === 'alumno') {
            // Eliminar el registro en la tabla alumnos
            $user->alumno()->delete(); //aplicamos el método alumno() del modelo User
        } elseif ($user->rol === 'profesor') {
            // Eliminar el registro en la tabla profesores
            $user->profesor()->delete(); //aplicamos el método profesor() del modelo User
        }
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        if ($user->rol === 'alumno') {
            // Restaurar el registro en la tabla alumnos
            $user->alumno()->restore(); //aplicamos el método alumno() del modelo User
        } elseif ($user->rol === 'profesor') {
            // Restaurar el registro en la tabla profesores
            $user->profesor()->restore(); //aplicamos el método profesor() del modelo User
        }
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        if ($user->rol === 'alumno') {
            // Forzar eliminación del registro en la tabla alumnos
            $user->alumno()->forceDelete(); //aplicamos el método alumno() del modelo User
        } elseif ($user->rol === 'profesor') {
            // Forzar eliminación del registro en la tabla profesores
            $user->profesor()->forceDelete(); //aplicamos el método profesor() del modelo User
        }
    }
}
