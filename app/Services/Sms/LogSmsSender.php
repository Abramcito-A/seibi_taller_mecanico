<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

/**
 * Modo de desarrollo: el SMS no sale del servidor; su contenido se escribe en storage/logs/laravel.log.
 */
class LogSmsSender implements SmsSender
{
    public function send(string $recipient, string $message): void
    {
        Log::info('SMS simulado (SEIBI_SMS_DRIVER=log); no se entregó al destinatario.', [
            'destinatario' => '••••'.substr($recipient, -4),
            'mensaje' => $message,
        ]);
    }
}
