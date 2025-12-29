<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificaciones';

    protected $fillable = [
        'alumno_id',
        'materia_id',
        'profesor_id',
        'grupo_id',
        'trimestre',
        'calificacion'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class); // una calificación pertenece a un alumno
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class); // una calificación pertenece a una materia
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class); // una calificación pertenece a un profesor
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class); // una calificación pertenece a un grupo
    }
}
