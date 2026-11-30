<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Primer acceso: mientras el usuario no defina su pregunta secreta, cualquier página interna lo lleva a configurarla.
 */
class EnsureSecurityQuestionIsConfigured
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && ! $user->hasSecurityQuestion()) {
            if ($request->expectsJson()) {
                abort(403, 'Configura tu pregunta secreta antes de continuar.');
            }

            return redirect()->route('security-question.edit')
                ->with('info', 'Antes de continuar, elige una pregunta secreta. Te servirá para recuperar tu cuenta si olvidas la contraseña.');
        }

        return $next($request);
    }
}
