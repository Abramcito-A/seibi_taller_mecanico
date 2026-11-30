<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Log;

/**
 * Bitácora de seguridad (storage/logs/security-AAAA-MM-DD.log): quién intentó entrar, desde dónde y con qué resultado.
 * Nunca registra contraseñas, códigos, respuestas secretas ni tokens.
 */
class SecurityAuditLog
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function record(string $event, array $context = [], string $level = 'info'): void
    {
        $request = request();

        Log::channel('security')->log($level, $event, array_merge([
            'ip' => $request->ip(),
            'navegador' => mb_substr((string) $request->userAgent(), 0, 180),
        ], $context));
    }
}
