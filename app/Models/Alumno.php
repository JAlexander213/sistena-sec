<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $fillable = [
        'user_id',
        'grado',
        'grupo',
        'tutor_gmail'
    ];

    // Relación con User
    public function user()
    {
        //belongsTo sirve para definir una relación inversa uno a uno o muchos a uno
        return $this->belongsTo(User::class); // un alumno pertenece a un usuario
    }

    // Relación alumno -> calificaciones (1:N)
    public function calificaciones()
    {
        //hasMany sirve para definir una relación uno a muchos
        return $this->hasMany(Calificacion::class); // un alumno puede tener muchas calificaciones
    }

    // Relación alumno -> grupos (N:M)
    public function grupos()
    {
        return $this->belongsToMany(
            Grupo::class,
            'alumno_grupo',
            'alumno_id',
            'grupo_id'
        );
    }
}
