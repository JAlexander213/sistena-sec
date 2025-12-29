<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GrupoService;
use App\Models\Profesor;
use Illuminate\Http\Request;
use App\Models\Grupo;

class GrupoController extends Controller
{
    public function __construct(
        protected GrupoService $service
    ) {}

    public function index()
    {
        $grupos = $this->service->list();

        return view('admin.grupos.index', compact('grupos'));
    }

    //este metodo usa el modelo Profesor para obtener todos los profesores y pasarlos a la vista
    public function create()
    {
        return view('admin.grupos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'grado' => 'required|integer',
        ]);

        $this->service->create($validated);

        return back()->with('success', 'Grupo creado correctamente.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return back()->with('success', 'Grupo eliminado correctamente.');
    }

    public function profesores(Grupo $grupo)
    {
        $asignaciones = \App\Models\MateriaProfesor::where('grupo_id', $grupo->id)->with('profesor.user', 'materia')->get();

        // profesores disponibles
        $profesores = Profesor::with('user')->get();

        // materias disponibles para el grado del grupo
        $materias = \App\Models\Materia::where('grado', $grupo->grado)->get();

        return view('admin.grupos.profesores', compact('grupo', 'profesores', 'materias', 'asignaciones'));
    }


    public function asignarProfesor(Request $request, Grupo $grupo)
    {
        $data = $request->validate([
            'profesor_id' => 'required|exists:profesores,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        $materia = \App\Models\Materia::find($data['materia_id']);

        \App\Models\MateriaProfesor::create([
            'profesor_id' => $data['profesor_id'],
            'materia_id' => $data['materia_id'],
            'grupo_id' => $grupo->id,
            'grado' => $materia->grado,
        ]);

        return back()->with('success', 'Profesor asignado correctamente.');
    }

    public function quitarProfesor(Grupo $grupo, Profesor $profesor, $materia_id)
    {
        \App\Models\MateriaProfesor::where('profesor_id', $profesor->id)
            ->where('materia_id', $materia_id)
            ->where('grupo_id', $grupo->id)
            ->delete();

        return back()->with('success', 'Profesor eliminado del grupo.');
    }

    public function tutores(Grupo $grupo)
    {
        $tutores = \App\Models\Tutor::with('user')->get();
        $tutorActual = $grupo->tutor;

        return view('admin.grupos.tutores', compact('grupo', 'tutores', 'tutorActual'));
    }

    public function asignarTutor(Request $request, Grupo $grupo)
    {
        $request->validate([
            'tutor_id' => 'required|exists:tutors,id',
        ]);

        // Remover tutor anterior si existe
        if ($grupo->tutor) {
            $grupo->tutor->update(['grupo_id' => null]);
        }

        // Asignar nuevo tutor
        \App\Models\Tutor::find($request->tutor_id)->update(['grupo_id' => $grupo->id]);

        return back()->with('success', 'Tutor asignado al grupo.');
    }

    public function quitarTutor(Grupo $grupo)
    {
        if ($grupo->tutor) {
            $grupo->tutor->update(['grupo_id' => null]);
        }

        return back()->with('success', 'Tutor removido del grupo.');
    }
}
