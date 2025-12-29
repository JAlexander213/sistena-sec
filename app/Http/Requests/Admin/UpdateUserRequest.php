<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        //sometimes permite que el campo sea opcional en la solicitud de actualización
        return [
        'nombre'          => ['sometimes', 'string', 'max:255'],
        'apellido'        => ['sometimes', 'string', 'max:255'],

        'email' => ['nullable', 'email', 'unique:users,email,' . $this->route('usuario')],

        'password'        => ['nullable', 'string', 'min:6'], //nullable permite que el campo sea opcional

        'rol'             => ['required', 'in:admin,profesor,alumno'],
        'anio_nacimiento' => ['required', 'integer', 'digits:4'],
        'status'          => ['sometimes', 'boolean'],
    ];
    //diferencia entre sometimes y nullable es que sometimes solo valida si el campo está presente en la solicitud, mientras que nullable permite que el campo esté ausente o tenga un valor nulo.
    }
}