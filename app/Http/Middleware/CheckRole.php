<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Si el usuario tiene uno de los roles permitidos
        if ($request->user()->hasRole($roles)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Acceso denegado. Permisos insuficientes.',
                'rol_actual' => $request->user()->rol->nombre ?? 'Sin rol'
            ], 403);
        }

        abort(403, 'Acceso no autorizado: Su rol (' . ($request->user()->rol->nombre ?? 'Sin Rol') . ') no tiene permisos para acceder a esta sección.');
    }
}
