<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    protected $table = 'profesores';
    protected $fillable = ['user_id', 'especialidad'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'materia_profesor')
            ->withPivot('grupo_id', 'grado')
            ->withTimestamps();
    }
    
    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'grupo_profesor')
            ->withPivot('materia')
            ->withTimestamps();
    }
}
