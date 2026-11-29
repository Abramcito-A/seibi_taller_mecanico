<?php

namespace App\Services\Voice;

interface VoiceCaller
{
    /**
     * Realiza una llamada que lee el mensaje en voz alta.
     *
     * @param  string  $recipient  Número en formato internacional, solo dígitos (por ejemplo 528711234567).
     *
     * @throws VoiceDeliveryException
     */
    public function call(string $recipient, string $message): void;
}
