<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Alumno;
use App\Models\Profesor;
use App\Services\ActivityService;
use App\Models\AlumnoGrupo;
use App\Models\Tutor;

class UserService
{
    //Un closure es una función anónima que puede capturar variables del entorno en el que se define
    //no codigo sql directo, se usa Eloquent ORM para interactuar con la base de datos
    //Un ORM (Object-Relational Mapping) es una técnica de programación que permite convertir datos entre sistemas incompatibles utilizando lenguajes de programacion
    public function list($filters = [])
    {
        // Paginación de 20 usuarios por página con filtros
        $query = User::query();

        if (!empty($filters['rol'])) {
            $query->where('rol', $filters['rol']); // filtrar por rol
        }

        if (!empty($filters['search'])) { // filtrar por nombre o apellido
            $query->where(function ($q) use ($filters) { // closure para agrupar condiciones
                $q->where('nombre', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('apellido', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->latest()->paginate(20);
    }

    public function create(array $data)
    {
        // Crear usuario base
        $user = User::create([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'rol' => $data['rol'],
            'anio_nacimiento' => $data['anio_nacimiento'] ?? null,
        ]);

        // Si es alumno, crear registro en alumnos y asignar grupo
        if ($user->rol === 'alumno') {
            $grupo = \App\Models\Grupo::find($data['grupo_id']);
            $alumno = Alumno::create([
                'user_id' => $user->id,
                'grado' => $grupo->grado,
                'grupo' => $grupo->nombre,
                'tutor_gmail' => $data['tutor_gmail'] ?? null,
            ]);

            if (!empty($data['grupo_id'])) {
                AlumnoGrupo::create([
                    'alumno_id' => $alumno->id,
                    'grupo_id' => $data['grupo_id'],
                ]);
            }

            ActivityService::log(
                'Nuevo Alumno Registrado',
                "Se ha registrado un nuevo alumno: {$user->nombre} {$user->apellido}, ID: {$user->id}"
            );
        }

        // Si es profesor, crear registro en profesores
        if ($user->rol === 'profesor') {
            Profesor::create([
                'user_id' => $user->id,
                'especialidad' => $data['especialidad'],
            ]);

            ActivityService::log(
                'Nuevo Profesor Registrado',
                "Se ha registrado un nuevo profesor: {$user->nombre} {$user->apellido}, ID: {$user->id}"
            );
        }

        // Si es tutor, crear registro en tutores y asignar grupo
        if($user->rol === 'tutor') {
            Tutor::create([
                'user_id' => $user->id,
                'grupo_id' => $data['tutor_grupo_id'],
            ]);
            ActivityService::log(
                'Nuevo Tutor Registrado',
                "Se ha registrado un nuevo tutor: {$user->nombre} {$user->apellido}, ID: {$user->id}"
            );
        }

        return $user;
    }


    public function update($id, array $data)
    {
        $user = User::findOrFail($id); // Buscar usuario o fallar

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']); // Encriptar contraseña
        } else {
            unset($data['password']); // No actualizar contraseña si no se proporciona
        }

        if (!empty($data['nombre'])) {
            $data['nombre'] = $data['nombre'];
        } else {
            unset($data['nombre']); // No actualizar nombre si no se proporciona
        }


        if (!empty($data['email'])) {
            $data['email'] = $data['email'];
        } else {
            unset($data['email']); // No actualizar email si no se proporciona
        }


        return $user->update($data); // Observer actualiza alumno/profesor
    }

    public function delete($id)
    {
        return User::findOrFail($id)->delete();
    }

    public function find($id)
    {
        return User::findOrFail($id);
    }
}
