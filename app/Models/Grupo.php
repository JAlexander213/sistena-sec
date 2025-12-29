<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $fillable = ['nombre', 'grado'];

    public function tutor()
    {
        return $this->hasOne(Tutor::class);
    }

    // profesores que dan clase en este grupo (vía materias)

    public function profesores()
    {
        return $this->belongsToMany(Profesor::class, 'grupo_profesor') //indica que la tabla intermedia es grupo_profesor
            ->withPivot('materia')
            ->withTimestamps();
    }


    public function alumnos()
    {
        return $this->belongsToMany(
            Alumno::class,
            'alumno_grupo',
            'grupo_id',
            'alumno_id'
        );
    }
}
