<?php

namespace App\Services\Sms;

interface SmsSender
{
    /**
     * Envía un SMS de texto.
     *
     * @param  string  $recipient  Número en formato internacional, solo dígitos (por ejemplo 528711234567).
     *
     * @throws SmsDeliveryException
     */
    public function send(string $recipient, string $message): void;
}
