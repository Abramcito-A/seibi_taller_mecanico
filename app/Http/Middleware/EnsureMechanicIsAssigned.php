<?php

namespace App\Http\Middleware;

use App\Models\OrdenServicio;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Un mecánico solo puede consultar y trabajar las órdenes que la recepción le asignó. Se aplica a todas las rutas
 * internas con {orden} (orden, diagnósticos, cotizaciones, evidencias, buscador y seguimiento). Responde 404 para no
 * revelar que la orden existe.
 */
class EnsureMechanicIsAssigned
{
    public function handle(Request $request, Closure $next): Response
    {
        $orden = $request->route('orden');
        $user = $request->user();

        if ($user !== null && $user->hasRole('mecanico')) {
            if (! $orden instanceof OrdenServicio) {
                $orden = $orden !== null ? OrdenServicio::query()->find($orden) : null;
            }

            abort_if($orden !== null && ! $orden->isAssignedTo($user), 404);
        }

        return $next($request);
    }
}
