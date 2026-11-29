<?php

namespace App\Http\Controllers\Auth\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Destino tras iniciar sesión: la URL solicitada antes del login solo si pertenece a esta misma aplicación; cualquier
 * otro destino (otro dominio, esquema o ruta sospechosa) lleva al panel.
 */
trait RedirectsToIntendedPath
{
    protected function intendedPath(Request $request): string
    {
        $intendedUrl = $request->session()->pull('url.intended');

        if (! is_string($intendedUrl) || $intendedUrl === '' || str_contains($intendedUrl, '\\') || str_contains($intendedUrl, "\r") || str_contains($intendedUrl, "\n")) {
            return route('dashboard');
        }

        $parts = parse_url($intendedUrl);

        if ($parts === false || str_starts_with($intendedUrl, '//') || isset($parts['user']) || isset($parts['pass'])) {
            return route('dashboard');
        }

        if (isset($parts['host'])) {
            $applicationOrigin = parse_url((string) config('app.url'));
            $targetScheme = Str::lower($parts['scheme'] ?? '');
            $applicationScheme = Str::lower($applicationOrigin['scheme'] ?? '');
            $targetPort = $parts['port'] ?? ($targetScheme === 'https' ? 443 : 80);
            $applicationPort = $applicationOrigin['port'] ?? ($applicationScheme === 'https' ? 443 : 80);
            $sameOrigin = is_array($applicationOrigin)
                && Str::lower($parts['host']) === Str::lower($applicationOrigin['host'] ?? '')
                && $targetScheme === $applicationScheme
                && $targetPort === $applicationPort;

            if (! $sameOrigin) {
                return route('dashboard');
            }
        } elseif (isset($parts['scheme']) || isset($parts['port'])) {
            return route('dashboard');
        }

        $path = $parts['path'] ?? '/';

        if (! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return route('dashboard');
        }

        return $path
            .(isset($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
