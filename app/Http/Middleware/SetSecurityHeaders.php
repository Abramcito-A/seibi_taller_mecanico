<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeceras de seguridad para todas las páginas (panel interno y portal). No reemplaza las que una ruta ya definió,
 * como el «Referrer-Policy: no-referrer» del portal de cotizaciones.
 *
 * La CSP limita scripts, estilos, conexiones y formularios al propio sitio. Alpine evalúa expresiones en el navegador
 * («unsafe-eval») y quedan dos manejadores de eventos en línea (onsubmit/onerror); las imágenes de refacciones vienen de tiendas externas por
 * HTTPS. Con el servidor de Vite en marcha (public/hot, solo en desarrollo) se omite la CSP, porque Vite sirve los
 * recursos desde otro origen que puede ser una dirección IPv6 que la CSP no admite.
 */
class SetSecurityHeaders
{
    private const CONTENT_SECURITY_POLICY = "default-src 'self'; "
        ."script-src 'self' 'unsafe-inline' 'unsafe-eval'; "
        ."style-src 'self' 'unsafe-inline'; "
        ."img-src 'self' data: blob: https:; "
        ."font-src 'self' data:; "
        ."connect-src 'self'; "
        ."media-src 'self' blob:; "
        ."object-src 'none'; "
        ."base-uri 'self'; "
        ."form-action 'self'; "
        ."frame-ancestors 'none'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(self), microphone=(), geolocation=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ];

        if (! is_file(public_path('hot'))) {
            $headers['Content-Security-Policy'] = self::CONTENT_SECURITY_POLICY;
        }

        if ($request->isSecure() && app()->isProduction()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        return $response;
    }
}
