<?php

namespace App\Services;

use App\Models\Grupo;

use App\Services\ActivityService;

class GrupoService
{

    public function list()
    {
        return Grupo::latest()->paginate(20);
    }

    public function create(array $data): Grupo
    {
        return Grupo::create([
            'nombre' => $data['nombre'],
            'grado' => $data['grado'],
        ]);

        ActivityService::log(
            'Nuevo Grupo Creado',
            "Se ha creado un nuevo grupo: {$data['nombre']}, Grado: {$data['grado']}"
        );
    }

    public function find($id)
    {
        return Grupo::findOrFail($id);
    }

    public function delete($id)
    {
        return Grupo::findOrFail($id)->delete();
    }
}


?>