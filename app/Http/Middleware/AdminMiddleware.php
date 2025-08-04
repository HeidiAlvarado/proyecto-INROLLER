<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ← Esto es clave

class AdminMiddleware
{
    /**
     * Maneja la solicitud y verifica si el usuario tiene correo autorizado.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->email === 'admin@inroller.com') {
            return $next($request);
        }

        abort(403, 'Acceso denegado');
    }
}
