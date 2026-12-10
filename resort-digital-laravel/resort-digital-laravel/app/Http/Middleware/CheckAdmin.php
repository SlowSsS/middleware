<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Comprueba si el usuario autenticado es administrador (is_admin === true).
     * Si no lo es, devuelve un error 403.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->is_admin) {
            abort(403, 'Acceso denegado: Solo los administradores pueden entrar en la oficina de dirección.');
        }

        return $next($request);
    }
}
