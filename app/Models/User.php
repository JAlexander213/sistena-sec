<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Alumno;
use App\Models\Profesor;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    //fillable es para asignacion masiva de atributos
    protected $fillable = [
        'nombre',
        'apellido',
        'anio_nacimiento',
        'status',
        'rol',
        'email',
        'password'
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    //casts sirve para convertir atributos a tipos de datos especificos
    protected $casts = [
        'email_verified_at' => 'datetime', //datetime es un tipo de dato de php que representa una fecha y hora
        'password' => 'hashed', 
    ];

    public function alumno()
    {
        //hasOne sirve para definir una relación uno a uno
        return $this->hasOne(Alumno::class);  // un usuario puede ser un alumno
    }

    public function profesor()
    {
        //hasOne sirve para definir una relación uno a uno
        return $this->hasOne(Profesor::class); // un usuario puede ser un profesor
    }

    public function tutor()
    {
        //hasOne sirve para definir una relación uno a uno
        return $this->hasOne(Tutor::class); // un usuario puede ser un tutor
    }
}
