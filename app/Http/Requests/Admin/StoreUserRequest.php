<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'rol' => ['required', 'in:admin,profesor,alumno,tutor'],

            // alumno
            'grupo_id' => ['nullable', 'integer'],
            'tutor_gmail' => ['nullable', 'email'],

            // profesor
            'especialidad' => ['nullable', 'string', 'max:255'],

            'anio_nacimiento' => ['nullable', 'integer'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->sometimes('grupo_id', 'required|exists:grupos,id', function ($input) {
            return $input->rol === 'alumno';
        });

        $validator->sometimes('especialidad', 'required', function ($input) {
            return $input->rol === 'profesor';
        });

        $validator->sometimes('tutor_grupo_id', 'required|exists:grupos,id', function ($input) {
            return $input->rol === 'tutor';
        });
    }
}


?>