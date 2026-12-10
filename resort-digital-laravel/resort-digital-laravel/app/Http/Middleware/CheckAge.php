<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Comprueba si el usuario autenticado es mayor de edad (age >= 18).
     * Si es menor, lo redirige a /panel con el mensaje de acceso denegado.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || $user->age < 18) {
            return redirect('/panel')->with('error', 'Acceso denegado: Debes ser mayor de edad');
        }

        return $next($request);
    }
}
