<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Comprueba si el usuario ha iniciado sesión.
     * Si no está autenticado, lo redirige a /login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect('/login')->with('error', 'Debes iniciar sesión para acceder a esta zona.');
        }

        return $next($request);
    }
}
