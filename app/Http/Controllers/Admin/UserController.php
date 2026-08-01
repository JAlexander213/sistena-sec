<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Services\UserService;
use App\Models\Grupo;

class UserController extends Controller
{
    public function __construct(
        protected UserService $service
    ) {}

    public function index(Request $request)
    {
        //only obtiene solo los campos rol y search del request
        $filters = $request->only(['rol', 'search']); //obtiene los datos de la solicitud

        return view('admin.users.index', [
            'users' => $this->service->list($filters) //list es un metodo del atributo service
        ]);
    }



    public function create()
    {
        return view('admin.users.create', [
            'grupos' => Grupo::orderBy('grado')
                ->orderBy('nombre')
                ->get()
        ]);
    }

    public function edit($id)
    {
        if (!is_numeric($id)) {
            abort(404); // Si el ID no es numérico, mostrar error 404
        }

        $user = $this->service->find($id);
        return view('admin.users.edit', compact('user')); //compact crea un array con la variable user y la pasa a la vista
    }

    public function store(StoreUserRequest $request) //StoreUserRequest es un DTO que valida los datos de la solicitud (Data Transfer Object)
    {
        $this->service->create($request->validated()); //created es un metodo del atributo service
        return back()->with('success', 'Usuario creado.');
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $this->service->update($id, $request->validated()); //validated() devuelve un array con los datos validados del request
        return back()->with('success', 'Usuario actualizado.'); //with() sirve para enviar un mensaje a la vista
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return back()->with('success', 'Usuario eliminado.');
    }
}
