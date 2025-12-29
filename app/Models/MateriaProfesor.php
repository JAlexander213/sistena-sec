<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriaProfesor extends Model
{
    protected $table = 'materia_profesor';

    protected $fillable = ['profesor_id', 'materia_id', 'grupo_id', 'grado'];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }
}