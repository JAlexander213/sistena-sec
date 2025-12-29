<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$guards)
{
    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
            return match (Auth::user()->rol) {
                'admin'    => redirect()->route('admin'),
                'profesor' => redirect()->route('profesor.home'),
                'tutor'    => redirect()->route('tutor.home'),
                'alumno'   => redirect()->route('alumno.home'),
                default    => redirect('/'),
            };
        }
    }

    return $next($request);
}

}
