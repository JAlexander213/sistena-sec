<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = ['nombre', 'grado'];

    public function profesores()
    {
        return $this->belongsToMany(Profesor::class, 'materia_profesor')
            ->withPivot('grupo_id', 'grado')
            ->withTimestamps();
    }

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'materia_profesor', 'materia_id', 'grupo_id')
            ->withPivot('profesor_id', 'grado')
            ->withTimestamps();
    }
}
?>