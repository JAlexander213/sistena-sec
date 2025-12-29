<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $rol)
    {
        if (!Auth::check()) {
            return redirect('/login'); // Redirige a login si no está autenticado
        }

        if (Auth::user()->rol !== $rol) {
            abort(403, 'No tienes permisos para acceder a esta página.'); // Acceso denegado si el rol no coincide
        }

        return $next($request);
    }
}
