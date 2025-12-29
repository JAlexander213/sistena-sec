<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumnoGrupo extends Model
{
    protected $table = 'alumno_grupo';

    protected $fillable = [
        'alumno_id',
        'grupo_id',
    ];

    public $timestamps = true;
}
