<?php

namespace App\Services\Voice;

use Illuminate\Support\Facades\Log;

/**
 * Modo de desarrollo: no se realiza la llamada; el texto que se dictaría se escribe en storage/logs/laravel.log.
 */
class LogVoiceCaller implements VoiceCaller
{
    public function call(string $recipient, string $message): void
    {
        Log::info('Llamada simulada (SEIBI_VOICE_DRIVER=log); no se llamó al destinatario.', [
            'destinatario' => '••••'.substr($recipient, -4),
            'mensaje' => $message,
        ]);
    }
}
