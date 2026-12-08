<?php

use App\Http\Middleware\EnsureMechanicIsAssigned;
use App\Http\Middleware\EnsureSecurityQuestionIsConfigured;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetPortalSecurityHeaders;
use App\Http\Middleware\SetSecurityHeaders;
use App\Http\Middleware\StartSessionWithoutPrivateUrls;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Solo se confía en un proxy que corre en la misma máquina (p. ej. cloudflared o un servidor web local), para que
        // detrás de un túnel HTTPS Laravel respete X-Forwarded-Proto/Host y genere enlaces y formularios con https.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'role' => EnsureUserHasRole::class,
            'mechanic.assigned' => EnsureMechanicIsAssigned::class,
            'security.question' => EnsureSecurityQuestionIsConfigured::class,
            'portal.headers' => SetPortalSecurityHeaders::class,
        ]);
        // El portal de cotizaciones lleva el token en la URL: no debe guardarse como "URL anterior" en la sesión.
        $middleware->replaceInGroup('web', StartSession::class, StartSessionWithoutPrivateUrls::class);
        // CSP, anti-clickjacking, nosniff y HSTS (en producción con HTTPS) para todas las páginas.
        $middleware->appendToGroup('web', SetSecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Además de las contraseñas, las respuestas secretas nunca se devuelven al formulario tras un error.
        $exceptions->dontFlash([
            'current_password', 'password', 'password_confirmation',
            'respuesta', 'respuesta_secreta', 'respuesta_secreta_confirmation',
        ]);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Las llamadas fetch (Accept: application/json) reciben el aviso de sesión terminada en español.
        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            return response()->json(['message' => 'Tu sesión terminó. Inicia sesión de nuevo para continuar.'], 401);
        });

        $exceptions->render(function (HttpException $exception, Request $request) {
            $status = $exception->getStatusCode();

            // Sesión expirada (419) al confirmar una decisión en el portal: se vuelve a la cotización sin registrar nada.
            if ($status === 419 && $request->route()?->getName() === 'portal.cotizaciones.decide') {
                return redirect()
                    ->route('portal.cotizaciones.show', ['token' => (string) $request->route('token')])
                    ->with('portal_notice', 'La página estuvo abierta demasiado tiempo y, por seguridad, tu decisión no se registró. Revisa tu selección y confírmala de nuevo.');
            }

            if (! $request->expectsJson()) {
                return null;
            }

            // Respuestas JSON en español. El 404 se reemplaza siempre: el mensaje de Laravel revela el modelo buscado.
            // Los mensajes propios de la aplicación (p. ej. «Solo los borradores pueden modificarse.») se conservan.
            $frameworkMessages = ['', 'This action is unauthorized.', 'CSRF token mismatch.', 'Too Many Attempts.'];
            $spanishMessages = [
                403 => 'No tienes permiso para realizar esta acción.',
                404 => 'El recurso solicitado no existe o ya no está disponible.',
                419 => 'La página estuvo abierta demasiado tiempo. Recárgala para continuar.',
                429 => 'Hiciste demasiadas solicitudes seguidas. Espera un minuto e inténtalo de nuevo.',
            ];

            $replaceMessage = $status === 404 || in_array($exception->getMessage(), $frameworkMessages, true);
            if (! $replaceMessage || ! isset($spanishMessages[$status])) {
                return null;
            }

            return response()->json(['message' => $spanishMessages[$status]], $status, $exception->getHeaders());
        });
    })->create();
